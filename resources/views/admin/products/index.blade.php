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

        <div class="admin-page-head__actions">
            <x-button-primary :href="route('admin.products.create')">Add New Product</x-button-primary>
            <x-button-secondary :href="route('admin.product-categories.index')">Manage Categories</x-button-secondary>
        </div>
    </div>

    <div class="stack stack--lg">
        {{-- Product Dashboard Statistics --}}
        <section aria-label="Product Summary Statistics" class="admin-stats">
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
        </section>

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

                <div class="cluster">
                    <x-button-primary type="submit">Filter</x-button-primary>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['availability'] !== '' || ($filters['category'] ?? '') !== '')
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
                                        <div class="admin-table__actions admin-table__actions--icons">
                                            <a
                                                href="{{ route('admin.products.edit', $product->id) }}"
                                                class="btn btn--secondary btn--sm admin-icon-btn"
                                                title="Edit"
                                                aria-label="Edit {{ $product->name }}"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                                                </svg>
                                                <span class="sr-only">Edit</span>
                                            </a>
                                            <a
                                                href="{{ route('admin.products.preview', $product->id) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn btn--secondary btn--sm admin-icon-btn"
                                                title="Preview"
                                                aria-label="Preview {{ $product->name }}"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                <span class="sr-only">Preview</span>
                                            </a>

                                            @if ($product->status === 'published')
                                                <form method="POST" action="{{ route('admin.products.unpublish', $product->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="btn btn--secondary btn--sm admin-icon-btn"
                                                        title="Unpublish"
                                                        aria-label="Unpublish {{ $product->name }}"
                                                    >
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                                            <line x1="2" y1="2" x2="22" y2="22" />
                                                        </svg>
                                                        <span class="sr-only">Unpublish</span>
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.products.publish', $product->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="btn btn--primary btn--sm admin-icon-btn"
                                                        title="Publish"
                                                        aria-label="Publish {{ $product->name }}"
                                                    >
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg>
                                                        <span class="sr-only">Publish</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" data-confirm="Delete {{ $product->name }} permanently?">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn--danger btn--sm admin-icon-btn"
                                                    title="Delete"
                                                    aria-label="Delete {{ $product->name }}"
                                                >
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    </svg>
                                                    <span class="sr-only">Delete</span>
                                                </button>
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
