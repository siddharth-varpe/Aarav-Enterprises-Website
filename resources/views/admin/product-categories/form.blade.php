@php
    $pageTitle = $isEditing ? "Edit Category: {$category->name}" : 'Add Product Category';
    $formAction = $isEditing
        ? route('admin.product-categories.update', $category->id)
        : route('admin.product-categories.store');
@endphp

<x-layouts::admin
    :title="$pageTitle"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Product Categories', 'url' => route('admin.product-categories.index')],
        ['label' => $isEditing ? 'Edit Category' : 'Add Category'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>{{ $isEditing ? "Edit Category: {$category->name}" : 'Add Product Category' }}</h1>
            <p class="text-small">Only active categories with published products appear as public catalogue filters.</p>
        </div>

        <x-button-secondary :href="route('admin.product-categories.index')">Back to Categories</x-button-secondary>
    </div>

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="editor-grid">
            <div class="stack stack--lg">
                <section class="admin-panel stack">
                    <h2 class="h3">Category Details</h2>

                    <x-form-input
                        name="name"
                        label="Category Name"
                        :value="$category->name"
                        :required="true"
                        placeholder="e.g. Wall-Mounted RO Purifiers"
                        data-slug-source
                    />

                    <x-form-input
                        name="slug"
                        label="Category URL Identifier (Slug)"
                        :value="$category->slug"
                        :required="true"
                        placeholder="wall-mounted-ro-purifiers"
                        help="Lowercase letters, numbers, and hyphens only."
                        data-slug-target
                        :data-auto-slug="$isEditing ? 'false' : 'true'"
                    />

                    <x-form-input
                        name="description"
                        label="Category Description (Optional)"
                        type="textarea"
                        :value="$category->description"
                        placeholder="Optional short description for administrative reference or category summary."
                    />
                </section>

                <section class="admin-panel stack">
                    <h2 class="h3">Category Image (Optional)</h2>

                    @if ($category->imageUrl())
                        <div class="image-preview-box">
                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->image_alt ?: $category->name }}">
                            <label class="checkbox-field" style="margin-top: var(--space-2);">
                                <input type="checkbox" name="remove_image" value="1">
                                <span>Remove current category image</span>
                            </label>
                        </div>
                    @endif

                    <div id="category-image-preview" class="image-preview-box" hidden></div>

                    <div class="form-field">
                        <label for="field-category-image" class="form-label">Upload Category Image (JPG, PNG, WebP, max 5 MB)</label>
                        <input
                            id="field-category-image"
                            name="image"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-control"
                            data-image-input="category-image-preview"
                        >
                        @error('image')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-form-input
                        name="image_alt"
                        label="Image Alt Text"
                        :value="$category->image_alt"
                        placeholder="Descriptive alt text for category image"
                    />
                </section>
            </div>

            <aside class="stack stack--lg">
                <section class="admin-panel stack">
                    <h2 class="h3">Visibility &amp; Ordering</h2>

                    <div class="form-field">
                        <label class="checkbox-field">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                @checked((bool) old('is_active', $category->is_active))
                            >
                            <span>Active Category (visible for public filtering when products are published)</span>
                        </label>
                    </div>

                    <x-form-input
                        name="display_order"
                        label="Display Order"
                        type="number"
                        :value="$category->display_order ?? 0"
                        min="0"
                        max="99999"
                        help="Lower numbers appear earlier in category navigation."
                    />

                    <div class="stack stack--sm">
                        <x-button-primary type="submit">
                            {{ $isEditing ? 'Save Category Changes' : 'Create Category' }}
                        </x-button-primary>
                        <x-button-secondary :href="route('admin.product-categories.index')">Cancel</x-button-secondary>
                    </div>
                </section>
            </aside>
        </div>
    </form>
</x-layouts::admin>
