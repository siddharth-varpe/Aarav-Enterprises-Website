@php
    $pageTitle = $isEditing ? "Edit Product: {$product->name}" : 'Add New Product';
    $formAction = $isEditing ? route('admin.products.update', $product->id) : route('admin.products.store');

    $specRows = old('specs');
    if (! is_array($specRows)) {
        $specRows = $isEditing
            ? $product->specifications->map(fn ($s) => ['name' => $s->spec_name, 'value' => $s->spec_value])->toArray()
            : [['name' => '', 'value' => '']];
    }
    if (count($specRows) === 0) {
        $specRows = [['name' => '', 'value' => '']];
    }
@endphp

<x-layouts::admin
    :title="$pageTitle"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Products', 'url' => route('admin.products.index')],
        ['label' => $isEditing ? 'Edit Product' : 'Add Product'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>{{ $isEditing ? "Edit Product: {$product->name}" : 'Add New RO Product' }}</h1>
            <p class="text-small">Configure product details, photos, specifications, optional pricing, availability, and publication status.</p>
        </div>

        <div class="cluster">
            @if ($isEditing)
                <a href="{{ route('admin.products.preview', $product->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary">
                    Open Admin Preview
                </a>
            @endif
            <x-button-secondary :href="route('admin.products.index')">Back to Products</x-button-secondary>
        </div>
    </div>

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="editor-grid">
            {{-- Left Main Column: Basic Information, Photographs & Specifications --}}
            <div class="stack stack--lg">
                {{-- SECTION 1: BASIC INFORMATION --}}
                <section class="admin-panel stack">
                    <span class="eyebrow">Section 1</span>
                    <h2 class="h3">Basic Information</h2>

                    <x-form-input
                        name="name"
                        label="Product Name"
                        :value="$product->name"
                        :required="true"
                        placeholder="Owner-confirmed RO purifier name"
                        data-slug-source
                    />

                    <x-form-input
                        name="slug"
                        label="Unique Identifier (URL Slug)"
                        :value="$product->slug"
                        :required="true"
                        placeholder="owner-confirmed-product-slug"
                        help="Lowercase letters, numbers, and hyphens only. Generated automatically from Product Name unless edited."
                        data-slug-target
                        :data-auto-slug="$isEditing ? 'false' : 'true'"
                    />

                    <div class="grid grid--2">
                        <x-form-input
                            name="brand"
                            label="Brand Name (Optional)"
                            :value="$product->brand"
                            placeholder="Owner-confirmed brand"
                        />

                        <x-form-input
                            name="model_number"
                            label="Model Number (Optional)"
                            :value="$product->model_number"
                            placeholder="Owner-confirmed model code"
                        />
                    </div>

                    <div class="form-field">
                        <div style="display: flex; justify-content: space-between; align-items: baseline; gap: var(--space-3);">
                            <label for="field-category_id" class="form-label">Product Category</label>
                            <a href="{{ route('admin.product-categories.index') }}" class="text-small" target="_blank" rel="noopener noreferrer">Manage Categories</a>
                        </div>
                        <select id="field-category_id" name="category_id" class="form-control">
                            <option value="">Uncategorized</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string) old('category_id', $product->category_id) === (string) $category->id)
                                >
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Inactive)' }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-form-input
                        name="short_description"
                        label="Short Description"
                        type="textarea"
                        :value="$product->short_description"
                        placeholder="Concise 1-2 sentence summary displayed on the product card."
                    />

                    <x-form-input
                        name="full_description"
                        label="Full Description"
                        type="textarea"
                        :value="$product->full_description"
                        rows="6"
                        help="Detailed owner-confirmed overview shown when a customer views full product details. Supports plain text or simple Markdown lists."
                        placeholder="Describe confirmed features, suitability, and enquiry notes."
                    />
                </section>

                {{-- SECTION 2: PRODUCT PHOTOGRAPHS --}}
                <section class="admin-panel stack">
                    <span class="eyebrow">Section 2</span>
                    <h2 class="h3">Product Photographs</h2>
                    <p class="text-small">Upload authentic owner-supplied product photographs (JPG, PNG, or WebP, max 5 MB each). Aspect ratios are preserved cleanly without distortion.</p>

                    <div class="stack">
                        <strong class="text-small">Main Product Photograph</strong>

                        @if ($product->mainImageUrl())
                            <div class="image-preview-box">
                                <img src="{{ $product->mainImageUrl() }}" alt="{{ $product->resolvedMainImageAlt() }}">
                                <label class="checkbox-field" style="margin-top: var(--space-2);">
                                    <input type="checkbox" name="remove_main_image" value="1">
                                    <span>Remove current main photograph</span>
                                </label>
                            </div>
                        @endif

                        <div id="product-main-image-preview" class="image-preview-box" hidden></div>

                        <div class="form-field">
                            <label for="field-main_image" class="form-label">
                                {{ $product->mainImageUrl() ? 'Replace Main Image' : 'Upload Main Image' }}
                            </label>
                            <input
                                id="field-main_image"
                                name="main_image"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control"
                                data-image-input="product-main-image-preview"
                            >
                            @error('main_image')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-form-input
                            name="main_image_alt"
                            label="Main Image Alt Text"
                            :value="$product->main_image_alt"
                            placeholder="Descriptive alt text for accessibility and SEO"
                        />

                        @if (isset($demoAssets) && count($demoAssets) > 0)
                            <div class="stack stack--sm" style="padding-top: var(--space-2);">
                                <div>
                                    <strong class="text-small">Sample Product Image Library (Illustrative Only)</strong>
                                    <p class="text-small">
                                        Identify or select one of the six studio sample visuals below when preparing illustrative entries. Uploading a real product photograph above automatically overrides any selected sample image.
                                    </p>
                                </div>
                                <div class="demo-asset-grid" data-demo-asset-picker>
                                    @foreach ($demoAssets as $asset)
                                        @php
                                            $isSelectedAsset = old('demo_image_asset', $product->main_image_path) === $asset['image_path'];
                                        @endphp
                                        <label class="demo-asset-card {{ $isSelectedAsset ? 'is-selected' : '' }}">
                                            <input
                                                type="radio"
                                                name="demo_image_asset"
                                                value="{{ $asset['image_path'] }}"
                                                @checked($isSelectedAsset)
                                                data-demo-asset-radio
                                            >
                                            <img
                                                src="{{ asset($asset['thumb_path']) }}"
                                                alt="{{ $asset['alt_text'] }}"
                                                width="160"
                                                height="160"
                                                loading="lazy"
                                                class="demo-asset-card__img"
                                            >
                                            <span class="demo-asset-card__label">{{ $asset['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <hr class="admin-divider">

                    <div class="stack">
                        <strong class="text-small">Additional Product Photographs</strong>

                        @if ($isEditing && $product->images->count() > 0)
                            <div class="gallery-admin-grid">
                                @foreach ($product->images as $extraImg)
                                    <div class="gallery-admin-item stack stack--sm">
                                        <img
                                            src="{{ $extraImg->thumbUrl() }}"
                                            alt="{{ $extraImg->alt_text ?: $product->name }}"
                                            class="gallery-admin-item__img"
                                        >
                                        <input
                                            type="text"
                                            name="existing_image_alts[{{ $extraImg->id }}]"
                                            value="{{ old('existing_image_alts.' . $extraImg->id, $extraImg->alt_text) }}"
                                            placeholder="Alt text for photo"
                                            class="form-control"
                                            aria-label="Alt text for additional photograph"
                                        >
                                        <label class="checkbox-field">
                                            <input type="checkbox" name="remove_additional_images[]" value="{{ $extraImg->id }}">
                                            <span>Remove image</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="form-field">
                            <label for="field-additional_images" class="form-label">Add More Photographs (Up to 8 images)</label>
                            <input
                                id="field-additional_images"
                                name="additional_images[]"
                                type="file"
                                multiple
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control"
                                data-multi-image-input="product-additional-preview"
                            >
                            @error('additional_images')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                            @error('additional_images.*')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="product-additional-preview" class="gallery-admin-grid" hidden></div>
                    </div>
                </section>

                {{-- SECTION 3: PRODUCT SPECIFICATIONS --}}
                <section class="admin-panel stack" data-spec-repeater>
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: var(--space-3); flex-wrap: wrap;">
                        <div>
                            <span class="eyebrow">Section 3</span>
                            <h2 class="h3">Product Specifications</h2>
                            <p class="text-small">Add only verified specifications provided by the business owner or manufacturer.</p>
                        </div>
                        <button type="button" class="btn btn--secondary btn--sm" data-spec-add>
                            + Add Specification
                        </button>
                    </div>

                    <div class="stack" data-spec-list>
                        @foreach ($specRows as $idx => $spec)
                            <div class="spec-row" data-spec-row>
                                <div class="form-field">
                                    <label class="form-label" for="spec-name-{{ $idx }}">Specification</label>
                                    <input
                                        id="spec-name-{{ $idx }}"
                                        type="text"
                                        name="specs[{{ $idx }}][name]"
                                        value="{{ $spec['name'] ?? '' }}"
                                        placeholder="e.g. Purifier Type"
                                        class="form-control"
                                        maxlength="120"
                                    >
                                </div>
                                <div class="form-field">
                                    <label class="form-label" for="spec-value-{{ $idx }}">Value</label>
                                    <input
                                        id="spec-value-{{ $idx }}"
                                        type="text"
                                        name="specs[{{ $idx }}][value]"
                                        value="{{ $spec['value'] ?? '' }}"
                                        placeholder="e.g. RO"
                                        class="form-control"
                                        maxlength="255"
                                    >
                                </div>
                                <div class="spec-row__action">
                                    <button type="button" class="btn btn--danger btn--sm" data-spec-remove aria-label="Remove specification row">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <template data-spec-template>
                        <div class="spec-row" data-spec-row>
                            <div class="form-field">
                                <label class="form-label">Specification</label>
                                <input
                                    type="text"
                                    name="specs[__INDEX__][name]"
                                    placeholder="e.g. Storage Capacity"
                                    class="form-control"
                                    maxlength="120"
                                >
                            </div>
                            <div class="form-field">
                                <label class="form-label">Value</label>
                                <input
                                    type="text"
                                    name="specs[__INDEX__][value]"
                                    placeholder="Owner-provided value"
                                    class="form-control"
                                    maxlength="255"
                                >
                            </div>
                            <div class="spec-row__action">
                                <button type="button" class="btn btn--danger btn--sm" data-spec-remove aria-label="Remove specification row">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </template>
                </section>
            </div>

            {{-- Right Sidebar Column: Section 4 (Pricing), Section 5 (Availability), Section 6 (Publishing) --}}
            <aside class="stack stack--lg">
                {{-- SECTION 4: PRICING --}}
                <section class="admin-panel stack">
                    <span class="eyebrow">Section 4</span>
                    <h2 class="h3">Pricing (Optional)</h2>
                    <p class="text-small">Choose whether to display actual price, show "Contact for Price", or hide price completely.</p>

                    <x-form-input
                        name="price_display_mode"
                        label="Price Display Preference"
                        type="select"
                        :value="old('price_display_mode', $product->price_display_mode)"
                        :required="true"
                        :options="[
                            'contact' => 'Contact for Price',
                            'show' => 'Display Actual Price',
                            'hide' => 'Hide Price Entirely',
                        ]"
                    />

                    <x-form-input
                        name="price"
                        label="Display Price (INR)"
                        type="number"
                        step="0.01"
                        min="0"
                        :value="$product->price"
                        placeholder="Leave blank if enquiry-only"
                    />

                    <x-form-input
                        name="offer_price"
                        label="Optional Offer Price (INR)"
                        type="number"
                        step="0.01"
                        min="0"
                        :value="$product->offer_price"
                        help="Must be less than or equal to Display Price when set."
                    />
                </section>

                {{-- SECTION 5: AVAILABILITY --}}
                <section class="admin-panel stack">
                    <span class="eyebrow">Section 5</span>
                    <h2 class="h3">Availability</h2>

                    <x-form-input
                        name="availability_status"
                        label="Availability Status"
                        type="select"
                        :value="old('availability_status', $product->availability_status)"
                        :required="true"
                        :options="[
                            'enquire' => 'Enquire for Availability',
                            'available' => 'Available',
                            'out_of_stock' => 'Out of Stock',
                        ]"
                    />
                </section>

                {{-- SECTION 6: PUBLISHING --}}
                <section class="admin-panel stack">
                    <span class="eyebrow">Section 6</span>
                    <h2 class="h3">Publishing</h2>

                    <x-form-input
                        name="status"
                        label="Publication Status"
                        type="select"
                        :value="old('status', $product->status)"
                        :required="true"
                        :options="[
                            'draft' => 'Draft (Hidden from public website)',
                            'published' => 'Published (Visible on /products)',
                        ]"
                    />

                    <div class="form-field">
                        <label class="checkbox-field">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked((bool) old('is_featured', $product->is_featured))
                            >
                            <span>Featured Product (highlighted in featured sorting)</span>
                        </label>
                    </div>

                    <div class="form-field">
                        <label class="checkbox-field">
                            <input
                                type="checkbox"
                                name="is_demo"
                                value="1"
                                @checked((bool) old('is_demo', $product->is_demo))
                            >
                            <span>Sample / Illustrative Product (shows Sample badge &amp; disclaimer; hidden in production unless demo mode enabled)</span>
                        </label>
                        @if ($product->is_demo)
                            <p class="form-help">
                                <strong>Converting to a real product:</strong> Update Name, Brand/Model, upload your real product photo, add confirmed specifications &amp; pricing/availability, then uncheck this box and save.
                            </p>
                        @endif
                    </div>

                    <x-form-input
                        name="display_order"
                        label="Display Order"
                        type="number"
                        min="0"
                        max="99999"
                        :value="$product->display_order ?? 0"
                        help="Lower numbers appear first in default product order."
                    />

                    <div class="stack stack--sm">
                        @if ($isEditing)
                            <x-button-primary type="submit" name="submit_action" value="save">
                                Save Product Changes
                            </x-button-primary>
                            @if ($product->status !== 'published')
                                <x-button-primary type="submit" name="submit_action" value="publish">
                                    Save &amp; Publish Product
                                </x-button-primary>
                            @else
                                <x-button-secondary type="submit" name="submit_action" value="draft">
                                    Move to Drafts
                                </x-button-secondary>
                            @endif
                        @else
                            <x-button-primary type="submit" name="submit_action" value="publish">
                                Save &amp; Publish Product
                            </x-button-primary>
                            <x-button-secondary type="submit" name="submit_action" value="draft">
                                Save as Draft
                            </x-button-secondary>
                        @endif

                        <x-button-secondary type="submit" name="submit_action" value="preview">
                            Save &amp; Preview
                        </x-button-secondary>
                    </div>
                </section>
            </aside>
        </div>
    </form>
</x-layouts::admin>
