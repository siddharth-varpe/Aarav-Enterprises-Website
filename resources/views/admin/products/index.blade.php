<x-layouts::admin
    title="Manage Products"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Products'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>RO Water Purifier Products</h1>
            <p class="text-small">Add, edit, upload photographs, manage specifications, and publish products.</p>
        </div>

        <div class="cluster">
            <x-button-primary :href="route('admin.products.create')">Add New Product</x-button-primary>
            <x-button-secondary :href="route('admin.product-categories.index')">Manage Categories</x-button-secondary>
        </div>
    </div>

    <div class="stack stack--lg">
        {{-- Product Dashboard Statistics --}}
        <section aria-label="Product Summary Statistics" class="admin-stats admin-stats--five">
            <div class="admin-stat">
                <span class="admin-stat__label">Total Products</span>
                <span class="admin-stat__value">{{ $stats['total'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Published</span>
                <span class="admin-stat__value">{{ $stats['published'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Drafts</span>
                <span class="admin-stat__value">{{ $stats['drafts'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Featured</span>
                <span class="admin-stat__value">{{ $stats['featured'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Demo Products</span>
                <span class="admin-stat__value">{{ $stats['demo'] }}</span>
            </div>
        </section>

        @if ($stats['demo'] > 0)
            <div class="notice text-small">
                <strong>Sample Catalogue Mode:</strong>
                @if ($demoModeEnabled)
                    Illustrative demo entries are currently <strong>visible</strong> on <code>/products</code> (`PRODUCT_DEMO_MODE=true`). Edit any sample entry below to convert it into a verified real product once your owner photographs and model details are ready.
                @else
                    Illustrative demo entries are currently <strong>hidden</strong> from public visitors (`PRODUCT_DEMO_MODE=false`). Only verified non-demo published products appear on <code>/products</code>.
                @endif
            </div>
        @endif

        {{-- Filters & Product Table --}}
        <section class="admin-panel stack">
            <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filters admin-filters--products">
                <x-form-input
                    name="q"
                    label="Search Products"
                    :value="$filters['q']"
                    placeholder="Product name, brand, model, or slug"
                />

                <x-form-input
                    name="category"
                    label="Category"
                    type="select"
                    :value="$filters['category']"
                    :options="['' => 'All Categories'] + $categories->pluck('name', 'id')->toArray()"
                />

                <x-form-input
                    name="status"
                    label="Publication"
                    type="select"
                    :value="$filters['status']"
                    :options="[
                        '' => 'All Statuses',
                        'published' => 'Published',
                        'draft' => 'Draft',
                    ]"
                />

                <x-form-input
                    name="demo"
                    label="Catalogue Type"
                    type="select"
                    :value="$filters['demo']"
                    :options="[
                        '' => 'All Products',
                        'demo' => 'Sample / Demo Only',
                        'real' => 'Verified Real Products',
                    ]"
                />

                <div class="cluster">
                    <x-button-primary type="submit">Filter</x-button-primary>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['availability'] !== '' || ($filters['demo'] ?? '') !== '' || ($filters['category'] ?? '') !== '')
                        <x-button-secondary :href="route('admin.products.index')">Reset</x-button-secondary>
                    @endif
                </div>
            </form>

            @if ($products->count() > 0)
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Pricing</th>
                                <th>Availability</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                @php
                                    $pricing = $product->resolvedPricing();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="cluster">
                                            @if ($product->mainThumbUrl())
                                                <img
                                                    src="{{ $product->mainThumbUrl() }}"
                                                    alt="{{ $product->resolvedMainImageAlt() }}"
                                                    width="56"
                                                    height="42"
                                                    class="admin-table__thumb"
                                                >
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                @if ($product->is_demo)
                                                    <span class="badge badge--warning">Sample</span>
                                                @endif
                                                @if ($product->is_featured)
                                                    <span class="badge badge--featured">Featured</span>
                                                @endif
                                                <div class="text-small">
                                                    {{ collect([$product->brand, $product->model_number])->filter()->implode(' • ') ?: '-' }}
                                                </div>
                                                <div class="text-small text-mono">{{ $product->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-small">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                                    <td class="text-small tabular-nums">
                                        @if ($pricing === null)
                                            <span class="badge badge--draft">Hidden</span>
                                        @elseif ($pricing['mode'] === 'contact')
                                            <span>Contact for Price</span>
                                        @else
                                            <strong>{{ $pricing['label'] }}</strong>
                                            @if ($pricing['regular'])
                                                <div class="text-small">MRP: {{ $pricing['regular'] }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-small">
                                        @if ($product->availability_status === 'available')
                                            <span class="badge badge--published">Available</span>
                                        @elseif ($product->availability_status === 'out_of_stock')
                                            <span class="badge badge--danger">Out of Stock</span>
                                        @else
                                            <span class="badge badge--scheduled">Enquire</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->status === 'published')
                                            <span class="badge badge--published">Published</span>
                                        @else
                                            <span class="badge badge--draft">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="admin-table__actions">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn--secondary btn--sm">Edit</a>
                                            <a href="{{ route('admin.products.preview', $product->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary btn--sm">Preview</a>

                                            @if ($product->status === 'published')
                                                <form method="POST" action="{{ route('admin.products.unpublish', $product->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn--secondary btn--sm">Unpublish</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.products.publish', $product->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn--primary btn--sm">Publish</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" data-confirm="Delete {{ $product->name }} permanently?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-bar">
                    {{ $products->links() }}
                </div>
            @else
                <div class="notice">
                    <p class="text-body">
                        @if ($stats['total'] === 0)
                            No products have been added yet. Add verified RO water purifier products once ready.
                        @else
                            No matching products found for the selected filters.
                        @endif
                    </p>
                    <div style="margin-top: var(--space-3);">
                        <x-button-primary :href="route('admin.products.create')" size="sm">Add First Product</x-button-primary>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts::admin>
