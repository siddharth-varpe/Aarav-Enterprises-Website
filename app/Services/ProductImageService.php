<?php

namespace App\Services;

use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ProductImageService
{
    private const MAX_MAIN_WIDTH = 1400;

    private const MAX_THUMB_WIDTH = 560;

    /**
     * Validate and store an uploaded product or category image under storage/app/public/{directory}.
     * Generates a WebP variant pair (full + thumbnail) when GD WebP is available.
     *
     * @return array{path: string, thumb_path: ?string}
     */
    public function storeUploadedImage(
        UploadedFile $file,
        string $directory = 'products/main',
        bool $generateThumb = true
    ): array {
        $realPath = $file->getRealPath();
        if (! $realPath) {
            throw new InvalidArgumentException('Uploaded image could not be read.');
        }

        $imageInfo = @getimagesize($realPath);
        if ($imageInfo === false) {
            throw new InvalidArgumentException('Uploaded file is not a valid raster image.');
        }

        $mime = $imageInfo['mime'] ?? '';
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new InvalidArgumentException('Unsupported image MIME type.');
        }

        $directory = trim($directory, '/');

        if ($this->canConvertToWebp()) {
            $webpMain = $this->encodeResizedWebp(
                $realPath,
                $mime,
                $directory,
                (int) $imageInfo[0],
                (int) $imageInfo[1],
                self::MAX_MAIN_WIDTH
            );

            if ($webpMain !== null) {
                $webpThumb = null;
                if ($generateThumb) {
                    $webpThumb = $this->encodeResizedWebp(
                        $realPath,
                        $mime,
                        $directory . '/thumbs',
                        (int) $imageInfo[0],
                        (int) $imageInfo[1],
                        self::MAX_THUMB_WIDTH
                    );
                }

                return [
                    'path' => $webpMain,
                    'thumb_path' => $webpThumb,
                ];
            }
        }

        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'bin',
        };

        $filename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs($directory, $filename, 'public');

        if (! $storedPath) {
            throw new InvalidArgumentException('Failed to store uploaded image.');
        }

        $rawBytes = @file_get_contents($realPath);
        if (is_string($rawBytes) && $rawBytes !== '') {
            MediaAsset::storeBytes($storedPath, $mime, $rawBytes);
        }

        return [
            'path' => $storedPath,
            'thumb_path' => null,
        ];
    }

    /**
     * Delete a stored product/category image from the public disk only if unreferenced elsewhere.
     */
    public function deleteIfUnused(?string $path, ?int $ignoreProductId = null, ?int $ignoreCategoryId = null): void
    {
        if (! $path || Str::startsWith(ltrim($path, '/'), 'assets/')) {
            return;
        }

        $usedInProducts = Product::query()
            ->when($ignoreProductId !== null, fn ($q) => $q->where('id', '!=', $ignoreProductId))
            ->where(function ($q) use ($path) {
                $q->where('main_image_path', $path)
                    ->orWhere('main_thumb_path', $path);
            })
            ->exists();

        if ($usedInProducts) {
            return;
        }

        $usedInGallery = ProductImage::query()
            ->when($ignoreProductId !== null, fn ($q) => $q->where('product_id', '!=', $ignoreProductId))
            ->where(function ($q) use ($path) {
                $q->where('image_path', $path)
                    ->orWhere('thumb_path', $path);
            })
            ->exists();

        if ($usedInGallery) {
            return;
        }

        $usedInCategories = ProductCategory::query()
            ->when($ignoreCategoryId !== null, fn ($q) => $q->where('id', '!=', $ignoreCategoryId))
            ->where('image_path', $path)
            ->exists();

        if ($usedInCategories) {
            return;
        }

        Storage::disk('public')->delete($path);
        MediaAsset::removePath($path);
    }

    private function canConvertToWebp(): bool
    {
        return extension_loaded('gd') && function_exists('imagewebp');
    }

    private function encodeResizedWebp(
        string $realPath,
        string $mime,
        string $directory,
        int $width,
        int $height,
        int $maxWidth
    ): ?string {
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
            default => false,
        };

        if (! $source) {
            return null;
        }

        $target = $source;

        if ($width > $maxWidth && $height > 0) {
            $newHeight = max(1, (int) round(($height / $width) * $maxWidth));
            $resized = imagecreatetruecolor($maxWidth, $newHeight);
            if ($resized) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
                imagedestroy($source);
                $target = $resized;
            }
        } else {
            imagepalettetotruecolor($target);
            imagealphablending($target, true);
            imagesavealpha($target, true);
        }

        ob_start();
        $encoded = imagewebp($target, null, 82);
        $webpBytes = ob_get_clean();
        imagedestroy($target);

        if (! $encoded || ! is_string($webpBytes)) {
            return null;
        }

        $path = $directory . '/' . Str::uuid()->toString() . '.webp';
        Storage::disk('public')->put($path, $webpBytes);
        MediaAsset::storeBytes($path, 'image/webp', $webpBytes);

        return $path;
    }
}
