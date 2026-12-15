<x-layouts::admin
    title="Product Categories"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Products', 'url' => route('admin.products.index')],
        ['label' => 'Product Categories'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>Product Categories</h1>
            <p class="text-small">Manage product categories shown as filters on the public RO Products page.</p>
        </div>

        <div class="admin-page-head__actions">
            <x-button-primary :href="route('admin.product-categories.create')">Add Product Category</x-button-primary>
            <x-button-secondary :href="route('admin.products.index')">Manage Products</x-button-secondary>
        </div>
    </div>

    <section class="admin-panel stack">
        @php
            $hasActiveFilters = $filters['q'] !== '' || $filters['active'] !== '';
        @endphp

        <form method="GET" action="{{ route('admin.product-categories.index') }}" class="admin-blog-toolbar">
            <div class="admin-filter-menu" data-admin-filter-menu>
                <button
                    type="button"
                    class="admin-filter-menu__trigger"
                    aria-haspopup="true"
                    aria-expanded="false"
                    aria-controls="admin-category-filter-panel"
                    data-admin-filter-trigger
                >
                    <svg class="admin-filter-menu__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg>
                    <span>Filter{{ $hasActiveFilters ? ' (Active)' : '' }}</span>
                    <svg class="admin-filter-menu__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>

                <div
                    id="admin-category-filter-panel"
                    class="admin-filter-menu__panel admin-filter-menu__panel--left"
                    hidden
                    data-admin-filter-panel
                >
                    <x-form-input
                        name="q"
                        label="Search Categories"
                        :value="$filters['q']"
                        placeholder="Category name or slug"
                    />

                    <x-form-input
                        name="active"
                        label="Status"
                        type="select"
                        :value="$filters['active']"
                        :options="[
                            '' => 'All Statuses',
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ]"
                    />

                    <div class="admin-filter-menu__actions">
                        <x-button-primary type="submit" size="sm">Apply</x-button-primary>
                        @if ($hasActiveFilters)
                            <x-button-secondary :href="route('admin.product-categories.index')" size="sm">Reset</x-button-secondary>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        @if ($categories->count() > 0)
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Order</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div class="cluster">
                                        @if ($category->imageUrl())
                                            <img
                                                src="{{ $category->imageUrl() }}"
                                                alt="{{ $category->image_alt ?: $category->name }}"
                                                width="48"
                                                height="36"
                                                class="admin-table__thumb"
                                            >
                                        @endif
                                        <div>
                                            <strong>{{ $category->name }}</strong>
                                            <div class="text-small text-mono">{{ $category->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="tabular-nums text-small">{{ $category->display_order }}</td>
                                <td class="tabular-nums text-small">{{ $category->products_count }}</td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="badge badge--published">Active</span>
                                    @else
                                        <span class="badge badge--draft">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-table__actions admin-table__actions--icons">
                                        <a
                                            href="{{ route('admin.product-categories.edit', $category->id) }}"
                                            class="btn btn--secondary btn--sm admin-icon-btn"
                                            title="Edit"
                                            aria-label="Edit {{ $category->name }}"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                                            </svg>
                                            <span class="sr-only">Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.product-categories.destroy', $category->id) }}" data-confirm="Delete category {{ $category->name }}? Assigned products will remain intact without a category.">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn--danger btn--sm admin-icon-btn"
                                                title="Delete"
                                                aria-label="Delete {{ $category->name }}"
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
                {{ $categories->links() }}
            </div>
        @else
            <div class="notice">
                <p class="text-body">
                    No product categories found. Create categories only when needed to group real owner-confirmed RO products.
                </p>
                <div style="margin-top: var(--space-3);">
                    <x-button-primary :href="route('admin.product-categories.create')" size="sm">Create Category</x-button-primary>
                </div>
            </div>
        @endif
    </section>
</x-layouts::admin>
