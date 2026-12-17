<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Services\MarkdownSanitizerService;
use App\Services\ProductImageService;
use App\Support\SafeDb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductImageService $imageService,
        private readonly MarkdownSanitizerService $sanitizer,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $categoryId = $request->query('category');
        $availability = (string) $request->query('availability', '');
        $demoFilter = (string) $request->query('demo', '');

        $stats = [
            'total' => Product::query()->count(),
            'published' => Product::query()->where('status', Product::STATUS_PUBLISHED)->count(),
            'drafts' => Product::query()->where('status', Product::STATUS_DRAFT)->count(),
            'featured' => Product::query()->where('is_featured', true)->count(),
            'demo' => Product::query()->where('is_demo', true)->count(),
        ];

        $products = Product::query()
            ->with(['category'])
            ->when($search !== '', function ($query) use ($search) {
                $like = SafeDb::likeOperator();
                $query->where(function ($sub) use ($search, $like) {
                    $sub->where('name', $like, "%{$search}%")
                        ->orWhere('brand', $like, "%{$search}%")
                        ->orWhere('model_number', $like, "%{$search}%")
                        ->orWhere('slug', $like, "%{$search}%");
                });
            })
            ->when(in_array($status, [Product::STATUS_DRAFT, Product::STATUS_PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->when(
                in_array($availability, [Product::AVAIL_AVAILABLE, Product::AVAIL_OUT_OF_STOCK, Product::AVAIL_ENQUIRE], true),
                fn ($q) => $q->where('availability_status', $availability)
            )
            ->when($demoFilter === 'demo', fn ($q) => $q->where('is_demo', true))
            ->when($demoFilter === 'real', fn ($q) => $q->where('is_demo', false))
            ->when($categoryId !== null && $categoryId !== '', fn ($q) => $q->where('category_id', (int) $categoryId))
            ->orderBy('display_order')
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'stats' => $stats,
            'categories' => ProductCategory::query()->orderBy('display_order')->orderBy('name')->get(),
            'demoModeEnabled' => Product::demoModeEnabled(),
            'filters' => [
                'q' => $search,
                'status' => $status,
                'category' => $categoryId,
                'availability' => $availability,
                'demo' => $demoFilter,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'status' => Product::STATUS_DRAFT,
                'price_display_mode' => Product::PRICE_CONTACT,
                'availability_status' => Product::AVAIL_ENQUIRE,
                'is_featured' => false,
                'is_demo' => false,
                'display_order' => 0,
            ]),
            'categories' => ProductCategory::query()->orderBy('display_order')->orderBy('name')->get(),
            'demoAssets' => Product::demoAssetCatalog(),
            'demoModeEnabled' => Product::demoModeEnabled(),
            'isEditing' => false,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $action = $request->input('submit_action');

        $status = match ($action) {
            'publish' => Product::STATUS_PUBLISHED,
            'draft' => Product::STATUS_DRAFT,
            default => $data['status'],
        };

        $mainImagePath = null;
        $mainThumbPath = null;
        $mainImageAlt = $data['main_image_alt'] ?? null;

        if ($request->hasFile('main_image')) {
            $stored = $this->imageService->storeUploadedImage($request->file('main_image'), 'products/main');
            $mainImagePath = $stored['path'];
            $mainThumbPath = $stored['thumb_path'];
        } elseif (filled($data['demo_image_asset'] ?? null)) {
            $demoAsset = collect(Product::demoAssetCatalog())->firstWhere('image_path', $data['demo_image_asset']);
            if ($demoAsset) {
                $mainImagePath = $demoAsset['image_path'];
                $mainThumbPath = $demoAsset['thumb_path'];
                if (blank($mainImageAlt)) {
                    $mainImageAlt = $demoAsset['alt_text'];
                }
            }
        }

        $additionalFiles = $request->file('additional_images', []);
        $additionalAlts = $request->input('additional_image_alts', []);
        $storedAdditional = [];

        foreach ($additionalFiles as $idx => $file) {
            if (! $file) {
                continue;
            }
            $stored = $this->imageService->storeUploadedImage($file, 'products/gallery');
            $storedAdditional[] = [
                'image_path' => $stored['path'],
                'thumb_path' => $stored['thumb_path'],
                'alt_text' => isset($additionalAlts[$idx]) ? trim((string) $additionalAlts[$idx]) : null,
                'display_order' => $idx,
            ];
        }

        $fullDescription = trim((string) ($data['full_description'] ?? ''));
        $fullDescriptionHtml = $fullDescription !== '' ? $this->sanitizer->toSafeHtml($fullDescription) : null;

        $product = DB::transaction(function () use (
            $data,
            $status,
            $mainImagePath,
            $mainThumbPath,
            $mainImageAlt,
            $fullDescription,
            $fullDescriptionHtml,
            $storedAdditional,
            $request
        ): Product {
            $product = Product::query()->create([
                'name' => trim($data['name']),
                'slug' => $data['slug'],
                'brand' => filled($data['brand'] ?? null) ? trim((string) $data['brand']) : null,
                'model_number' => filled($data['model_number'] ?? null) ? trim((string) $data['model_number']) : null,
                'category_id' => $data['category_id'] ?? null,
                'short_description' => filled($data['short_description'] ?? null) ? trim((string) $data['short_description']) : null,
                'full_description' => $fullDescription !== '' ? $fullDescription : null,
                'full_description_html' => $fullDescriptionHtml,
                'main_image_path' => $mainImagePath,
                'main_thumb_path' => $mainThumbPath,
                'main_image_alt' => $mainImagePath ? $mainImageAlt : null,
                'price' => $data['price'],
                'offer_price' => $data['offer_price'],
                'price_display_mode' => $data['price_display_mode'],
                'availability_status' => $data['availability_status'],
                'status' => $status,
                'is_featured' => (bool) ($data['is_featured'] ?? false),
                'is_demo' => (bool) ($data['is_demo'] ?? false),
                'display_order' => (int) ($data['display_order'] ?? 0),
                'published_at' => $status === Product::STATUS_PUBLISHED ? now() : null,
            ]);

            foreach ($storedAdditional as $galleryItem) {
                $product->images()->create($galleryItem);
            }

            foreach ($request->parsedSpecifications() as $spec) {
                $product->specifications()->create($spec);
            }

            return $product;
        });

        if ($action === 'preview') {
            return redirect()
                ->route('admin.products.preview', $product->id)
                ->with('status', 'Product saved. Showing admin preview.');
        }

        $message = $product->status === Product::STATUS_PUBLISHED
            ? "Product \"{$product->name}\" created and published."
            : "Product \"{$product->name}\" saved as draft.";

        return redirect()
            ->route('admin.products.edit', $product->id)
            ->with('status', $message);
    }

    public function edit(int $id): View
    {
        $product = Product::query()
            ->with(['category', 'images', 'specifications'])
            ->findOrFail($id);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => ProductCategory::query()->orderBy('display_order')->orderBy('name')->get(),
            'demoAssets' => Product::demoAssetCatalog(),
            'demoModeEnabled' => Product::demoModeEnabled(),
            'isEditing' => true,
        ]);
    }

    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $product = Product::query()->with(['images'])->findOrFail($id);
        $data = $request->validated();
        $action = $request->input('submit_action');

        $status = match ($action) {
            'publish' => Product::STATUS_PUBLISHED,
            'draft' => Product::STATUS_DRAFT,
            default => $data['status'],
        };

        $pathsToCleanup = [];
        $oldMainPath = $product->main_image_path;
        $oldMainThumbPath = $product->main_thumb_path;
        $newMainPath = $oldMainPath;
        $newMainThumbPath = $oldMainThumbPath;
        $mainImageAlt = $data['main_image_alt'] ?? null;

        if ($request->boolean('remove_main_image')) {
            if ($oldMainPath) {
                $pathsToCleanup[] = $oldMainPath;
            }
            if ($oldMainThumbPath) {
                $pathsToCleanup[] = $oldMainThumbPath;
            }
            $newMainPath = null;
            $newMainThumbPath = null;
        }

        if ($request->hasFile('main_image')) {
            $stored = $this->imageService->storeUploadedImage($request->file('main_image'), 'products/main');
            if ($oldMainPath) {
                $pathsToCleanup[] = $oldMainPath;
            }
            if ($oldMainThumbPath) {
                $pathsToCleanup[] = $oldMainThumbPath;
            }
            $newMainPath = $stored['path'];
            $newMainThumbPath = $stored['thumb_path'];
        } elseif (! $request->boolean('remove_main_image') && filled($data['demo_image_asset'] ?? null)) {
            $demoAsset = collect(Product::demoAssetCatalog())->firstWhere('image_path', $data['demo_image_asset']);
            if ($demoAsset && $demoAsset['image_path'] !== $oldMainPath) {
                if ($oldMainPath) {
                    $pathsToCleanup[] = $oldMainPath;
                }
                if ($oldMainThumbPath) {
                    $pathsToCleanup[] = $oldMainThumbPath;
                }
                $newMainPath = $demoAsset['image_path'];
                $newMainThumbPath = $demoAsset['thumb_path'];
                if (blank($mainImageAlt)) {
                    $mainImageAlt = $demoAsset['alt_text'];
                }
            }
        }

        $additionalFiles = $request->file('additional_images', []);
        $additionalAlts = $request->input('additional_image_alts', []);
        $storedAdditional = [];

        $nextOrder = ((int) $product->images()->max('display_order')) + 1;
        foreach ($additionalFiles as $idx => $file) {
            if (! $file) {
                continue;
            }
            $stored = $this->imageService->storeUploadedImage($file, 'products/gallery');
            $storedAdditional[] = [
                'image_path' => $stored['path'],
                'thumb_path' => $stored['thumb_path'],
                'alt_text' => isset($additionalAlts[$idx]) ? trim((string) $additionalAlts[$idx]) : null,
                'display_order' => $nextOrder++,
            ];
        }

        $removeGalleryIds = array_map('intval', $request->input('remove_additional_images', []));
        $existingAlts = $request->input('existing_image_alts', []);

        $fullDescription = trim((string) ($data['full_description'] ?? ''));
        $fullDescriptionHtml = $fullDescription !== '' ? $this->sanitizer->toSafeHtml($fullDescription) : null;

        DB::transaction(function () use (
            $product,
            $data,
            $status,
            $newMainPath,
            $newMainThumbPath,
            $mainImageAlt,
            $fullDescription,
            $fullDescriptionHtml,
            $removeGalleryIds,
            $existingAlts,
            $storedAdditional,
            $request,
            &$pathsToCleanup
        ): void {
            $publishedAt = $product->published_at;
            if ($status === Product::STATUS_PUBLISHED && ! $publishedAt) {
                $publishedAt = now();
            }

            $product->update([
                'name' => trim($data['name']),
                'slug' => $data['slug'],
                'brand' => filled($data['brand'] ?? null) ? trim((string) $data['brand']) : null,
                'model_number' => filled($data['model_number'] ?? null) ? trim((string) $data['model_number']) : null,
                'category_id' => $data['category_id'] ?? null,
                'short_description' => filled($data['short_description'] ?? null) ? trim((string) $data['short_description']) : null,
                'full_description' => $fullDescription !== '' ? $fullDescription : null,
                'full_description_html' => $fullDescriptionHtml,
                'main_image_path' => $newMainPath,
                'main_thumb_path' => $newMainThumbPath,
                'main_image_alt' => $newMainPath ? $mainImageAlt : null,
                'price' => $data['price'],
                'offer_price' => $data['offer_price'],
                'price_display_mode' => $data['price_display_mode'],
                'availability_status' => $data['availability_status'],
                'status' => $status,
                'is_featured' => (bool) ($data['is_featured'] ?? false),
                'is_demo' => (bool) ($data['is_demo'] ?? false),
                'display_order' => (int) ($data['display_order'] ?? 0),
                'published_at' => $publishedAt,
            ]);

            if (count($removeGalleryIds) > 0) {
                $toDelete = $product->images()->whereIn('id', $removeGalleryIds)->get();
                foreach ($toDelete as $img) {
                    $pathsToCleanup[] = $img->image_path;
                    if ($img->thumb_path) {
                        $pathsToCleanup[] = $img->thumb_path;
                    }
                    $img->delete();
                }
            }

            foreach ($existingAlts as $imageId => $altText) {
                if (in_array((int) $imageId, $removeGalleryIds, true)) {
                    continue;
                }
                ProductImage::query()
                    ->where('product_id', $product->id)
                    ->where('id', (int) $imageId)
                    ->update(['alt_text' => trim((string) $altText) ?: null]);
            }

            foreach ($storedAdditional as $galleryItem) {
                $product->images()->create($galleryItem);
            }

            $product->specifications()->delete();
            foreach ($request->parsedSpecifications() as $spec) {
                $product->specifications()->create($spec);
            }
        });

        foreach (array_unique(array_filter($pathsToCleanup)) as $path) {
            $this->imageService->deleteIfUnused($path, ignoreProductId: $product->id);
        }

        if ($action === 'preview') {
            return redirect()
                ->route('admin.products.preview', $product->id)
                ->with('status', 'Product changes saved. Showing admin preview.');
        }

        return redirect()
            ->route('admin.products.edit', $product->id)
            ->with('status', "Product \"{$product->name}\" updated.");
    }

    public function publish(int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->update([
            'status' => Product::STATUS_PUBLISHED,
            'published_at' => $product->published_at ?? now(),
        ]);

        return back()->with('status', "Product \"{$product->name}\" published.");
    }

    public function unpublish(int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->update([
            'status' => Product::STATUS_DRAFT,
        ]);

        return back()->with('status', "Product \"{$product->name}\" moved to drafts.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = Product::query()->with('images')->findOrFail($id);
        $name = $product->name;

        $paths = array_filter([
            $product->main_image_path,
            $product->main_thumb_path,
        ]);

        foreach ($product->images as $img) {
            $paths[] = $img->image_path;
            if ($img->thumb_path) {
                $paths[] = $img->thumb_path;
            }
        }

        DB::transaction(fn () => $product->delete());

        foreach (array_unique(array_filter($paths)) as $path) {
            $this->imageService->deleteIfUnused($path);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Product \"{$name}\" deleted.");
    }

    public function preview(int $id): View
    {
        $product = Product::query()
            ->with(['category', 'images', 'specifications'])
            ->findOrFail($id);

        return view('admin.products.preview', [
            'product' => $product,
        ]);
    }
}
