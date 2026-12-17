<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductCategoryRequest;
use App\Http\Requests\Admin\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
use App\Services\ProductImageService;
use App\Support\SafeDb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function __construct(
        private readonly ProductImageService $imageService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $activeFilter = (string) $request->query('active', '');

        $categories = ProductCategory::query()
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $like = SafeDb::likeOperator();
                $query->where(function ($sub) use ($search, $like) {
                    $sub->where('name', $like, "%{$search}%")
                        ->orWhere('slug', $like, "%{$search}%");
                });
            })
            ->when($activeFilter === '1', fn ($q) => $q->where('is_active', true))
            ->when($activeFilter === '0', fn ($q) => $q->where('is_active', false))
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.product-categories.index', [
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'active' => $activeFilter,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.product-categories.form', [
            'category' => new ProductCategory([
                'is_active' => true,
                'display_order' => 0,
            ]),
            'isEditing' => false,
        ]);
    }

    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $stored = $this->imageService->storeUploadedImage(
                $request->file('image'),
                'products/categories',
                generateThumb: false
            );
            $imagePath = $stored['path'];
        }

        $category = ProductCategory::query()->create([
            'name' => trim($data['name']),
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $data['image_alt'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'display_order' => (int) ($data['display_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.product-categories.index')
            ->with('status', "Category \"{$category->name}\" created.");
    }

    public function edit(int $id): View
    {
        $category = ProductCategory::query()->withCount('products')->findOrFail($id);

        return view('admin.product-categories.form', [
            'category' => $category,
            'isEditing' => true,
        ]);
    }

    public function update(UpdateProductCategoryRequest $request, int $id): RedirectResponse
    {
        $category = ProductCategory::query()->findOrFail($id);
        $data = $request->validated();

        $oldImagePath = $category->image_path;
        $newImagePath = $oldImagePath;
        $removeImage = $request->boolean('remove_image');

        if ($removeImage) {
            $newImagePath = null;
        }

        if ($request->hasFile('image')) {
            $stored = $this->imageService->storeUploadedImage(
                $request->file('image'),
                'products/categories',
                generateThumb: false
            );
            $newImagePath = $stored['path'];
        }

        $category->update([
            'name' => trim($data['name']),
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'image_path' => $newImagePath,
            'image_alt' => $newImagePath ? ($data['image_alt'] ?? null) : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'display_order' => (int) ($data['display_order'] ?? 0),
        ]);

        if ($oldImagePath && $oldImagePath !== $newImagePath) {
            $this->imageService->deleteIfUnused($oldImagePath, ignoreCategoryId: $category->id);
        }

        return redirect()
            ->route('admin.product-categories.edit', $category->id)
            ->with('status', "Category \"{$category->name}\" updated.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = ProductCategory::query()->findOrFail($id);
        $imagePath = $category->image_path;
        $name = $category->name;

        $category->delete();

        if ($imagePath) {
            $this->imageService->deleteIfUnused($imagePath);
        }

        return redirect()
            ->route('admin.product-categories.index')
            ->with('status', "Category \"{$name}\" removed. Existing products remain preserved without a category.");
    }
}
