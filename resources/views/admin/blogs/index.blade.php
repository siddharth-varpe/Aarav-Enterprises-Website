<x-layouts::admin
    title="Manage Blogs"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Blogs'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>Blog Articles</h1>
            <p class="text-small">Create, preview, publish, unpublish, and organize blog content.</p>
        </div>
        <x-button-primary :href="route('admin.blogs.create')">Create New Blog</x-button-primary>
    </div>

    <div class="stack stack--lg">
        {{-- Search & Filter Dropdown --}}
        <section class="admin-panel stack">
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="admin-blog-toolbar">
                <div class="admin-blog-toolbar__search">
                    <label for="admin-blog-search" class="sr-only">Search Articles</label>
                    <input
                        id="admin-blog-search"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Title, slug, or focus keyword"
                        maxlength="120"
                        class="form-control"
                    >
                    <button type="submit" class="btn btn--secondary btn--sm">Search</button>
                </div>

                @php
                    $hasActiveFilters = $filters['status'] !== '' || ($filters['category'] ?? '') !== '';
                @endphp

                <div class="admin-filter-menu" data-admin-filter-menu>
                    <button
                        type="button"
                        class="admin-filter-menu__trigger"
                        aria-haspopup="true"
                        aria-expanded="false"
                        aria-controls="admin-blog-filter-panel"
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
                        id="admin-blog-filter-panel"
                        class="admin-filter-menu__panel"
                        hidden
                        data-admin-filter-panel
                    >
                        <x-form-input
                            name="status"
                            label="Status"
                            type="select"
                            :value="$filters['status']"
                            :options="[
                                '' => 'All Statuses',
                                'published' => 'Published',
                                'draft' => 'Draft',
                            ]"
                        />

                        <x-form-input
                            name="category"
                            label="Category"
                            type="select"
                            :value="$filters['category']"
                            :options="['' => 'All Categories'] + $categories->pluck('name', 'id')->toArray()"
                        />

                        <div class="admin-filter-menu__actions">
                            <x-button-primary type="submit" size="sm">Apply</x-button-primary>
                            @if ($filters['q'] !== '' || $hasActiveFilters)
                                <x-button-secondary :href="route('admin.blogs.index')" size="sm">Reset</x-button-secondary>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            @if ($blogs->count() > 0)
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Published Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>
                                        <strong>{{ $blog->title }}</strong>
                                        <div class="text-small text-mono">/blog/{{ $blog->slug }}</div>
                                    </td>
                                    <td class="text-small">{{ $blog->category?->name ?? 'Uncategorized' }}</td>
                                    <td>
                                        @if ($blog->status === 'published' && $blog->published_at?->isFuture())
                                            <span class="badge badge--scheduled">Scheduled</span>
                                        @elseif ($blog->status === 'published')
                                            <span class="badge badge--published">Published</span>
                                        @else
                                            <span class="badge badge--draft">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-small tabular-nums">
                                        {{ $blog->published_at?->format('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td>
                                        <div class="admin-table__actions admin-table__actions--icons">
                                            <a
                                                href="{{ route('admin.blogs.edit', $blog->id) }}"
                                                class="btn btn--secondary btn--sm admin-icon-btn"
                                                title="Edit"
                                                aria-label="Edit {{ $blog->title }}"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                                                </svg>
                                                <span class="sr-only">Edit</span>
                                            </a>
                                            <a
                                                href="{{ route('admin.blogs.preview', $blog->id) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn btn--secondary btn--sm admin-icon-btn"
                                                title="Preview"
                                                aria-label="Preview {{ $blog->title }}"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                <span class="sr-only">Preview</span>
                                            </a>

                                            @if ($blog->status === 'published')
                                                <form method="POST" action="{{ route('admin.blogs.unpublish', $blog->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="btn btn--secondary btn--sm admin-icon-btn"
                                                        title="Unpublish"
                                                        aria-label="Unpublish {{ $blog->title }}"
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
                                                <form method="POST" action="{{ route('admin.blogs.publish', $blog->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="btn btn--primary btn--sm admin-icon-btn"
                                                        title="Publish"
                                                        aria-label="Publish {{ $blog->title }}"
                                                    >
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg>
                                                        <span class="sr-only">Publish</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog->id) }}" data-confirm="Delete this blog article permanently?">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn--danger btn--sm admin-icon-btn"
                                                    title="Delete"
                                                    aria-label="Delete {{ $blog->title }}"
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
                    {{ $blogs->links() }}
                </div>
            @else
                <div class="notice">
                    <p class="text-body">No matching blog articles found.</p>
                </div>
            @endif
        </section>

        {{-- Blog Categories Management --}}
        <section class="admin-panel stack">
            <div class="admin-page-head" style="margin-bottom: 0;">
                <div>
                    <h2 class="h3">Blog Categories</h2>
                    <p class="text-small">Create simple flat categories to organize educational articles.</p>
                </div>

                @php
                    $showCategoryForm = $errors->has('name') || $errors->has('description');
                @endphp
                <button
                    type="button"
                    class="btn btn--primary btn--sm"
                    aria-expanded="{{ $showCategoryForm ? 'true' : 'false' }}"
                    aria-controls="add-blog-category-panel"
                    data-admin-disclosure-toggle="add-blog-category-panel"
                >
                    Add Category
                </button>
            </div>

            <div id="add-blog-category-panel" class="admin-disclosure-panel" @if (! $showCategoryForm) hidden @endif>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="stack">
                    @csrf
                    <x-form-input name="name" label="New Category Name" :required="true" placeholder="e.g. Water Purifier Care" />
                    <x-form-input name="description" label="Short Description (Optional)" type="textarea" />
                    <div class="cluster">
                        <x-button-primary type="submit" size="sm">Save Category</x-button-primary>
                        <button
                            type="button"
                            class="btn btn--secondary btn--sm"
                            data-admin-disclosure-close="add-blog-category-panel"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <div class="stack">
                <strong class="text-small">Existing Categories ({{ $categories->count() }})</strong>
                @if ($categories->count() > 0)
                    <ul class="schema-list" style="gap: var(--space-3);">
                        @foreach ($categories as $category)
                            <li style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-3); padding-left: 0;">
                                <span>{{ $category->name }} <span class="text-small text-mono">({{ $category->slug }})</span></span>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" data-confirm="Remove this category? Articles will become uncategorized.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-small">No categories created yet.</p>
                @endif
            </div>
        </section>
    </div>
</x-layouts::admin>
