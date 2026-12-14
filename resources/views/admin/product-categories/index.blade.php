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

        <div class="cluster">
            <x-button-primary :href="route('admin.product-categories.create')">Add Product Category</x-button-primary>
            <x-button-secondary :href="route('admin.products.index')">Manage Products</x-button-secondary>
        </div>
    </div>

    <section class="admin-panel stack">
        <form method="GET" action="{{ route('admin.product-categories.index') }}" class="admin-filters">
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

            <div class="cluster">
                <x-button-primary type="submit">Filter</x-button-primary>
                @if ($filters['q'] !== '' || $filters['active'] !== '')
                    <x-button-secondary :href="route('admin.product-categories.index')">Reset</x-button-secondary>
                @endif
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
                                    <div class="admin-table__actions">
                                        <a href="{{ route('admin.product-categories.edit', $category->id) }}" class="btn btn--secondary btn--sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.product-categories.destroy', $category->id) }}" data-confirm="Delete category {{ $category->name }}? Assigned products will remain intact without a category.">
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
