<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\MediaAsset;
use App\Models\PageSeo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class BlogImageService
{
    private const MAX_WIDTH = 1600;

    /**
     * Validate and store an uploaded image under storage/app/public/{directory}.
     * Converts to WebP when GD WebP support is available; otherwise preserves the validated file.
     */
    public function storeUploadedImage(UploadedFile $file, string $directory = 'blog/featured'): string
    {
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
            $webpPath = $this->storeAsWebp($realPath, $mime, $directory, $imageInfo[0], $imageInfo[1]);
            if ($webpPath !== null) {
                return $webpPath;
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

        return $storedPath;
    }

    /**
     * Delete a stored image from the public disk only if no other blog or page SEO record references it.
     */
    public function deleteIfUnused(?string $path, ?int $ignoreBlogId = null, ?int $ignorePageSeoId = null): void
    {
        if (! $path) {
            return;
        }

        $usedInBlogs = Blog::query()
            ->when($ignoreBlogId !== null, fn ($q) => $q->where('id', '!=', $ignoreBlogId))
            ->where(function ($q) use ($path) {
                $q->where('featured_image_path', $path)
                    ->orWhere('og_image_path', $path);
            })
            ->exists();

        if ($usedInBlogs) {
            return;
        }

        $usedInPageSeo = PageSeo::query()
            ->when($ignorePageSeoId !== null, fn ($q) => $q->where('id', '!=', $ignorePageSeoId))
            ->where('og_image_path', $path)
            ->exists();

        if ($usedInPageSeo) {
            return;
        }

        Storage::disk('public')->delete($path);
        MediaAsset::removePath($path);
    }

    private function canConvertToWebp(): bool
    {
        return extension_loaded('gd') && function_exists('imagewebp');
    }

    private function storeAsWebp(string $realPath, string $mime, string $directory, int $width, int $height): ?string
    {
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

        if ($width > self::MAX_WIDTH && $height > 0) {
            $newHeight = (int) round(($height / $width) * self::MAX_WIDTH);
            $resized = imagecreatetruecolor(self::MAX_WIDTH, $newHeight);
            if ($resized) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, self::MAX_WIDTH, $newHeight, $width, $height);
                imagedestroy($source);
                $target = $resized;
            }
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
