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
        {{-- Filters & Article List --}}
        <section class="admin-panel stack">
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="admin-filters">
                <x-form-input
                    name="q"
                    label="Search Articles"
                    :value="$filters['q']"
                    placeholder="Title, slug, or focus keyword"
                />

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

                <div class="cluster">
                    <x-button-primary type="submit">Filter</x-button-primary>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || ($filters['category'] ?? '') !== '')
                        <x-button-secondary :href="route('admin.blogs.index')">Reset</x-button-secondary>
                    @endif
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
                                        <div class="admin-table__actions">
                                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn--secondary btn--sm">Edit</a>
                                            <a href="{{ route('admin.blogs.preview', $blog->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary btn--sm">Preview</a>

                                            @if ($blog->status === 'published')
                                                <form method="POST" action="{{ route('admin.blogs.unpublish', $blog->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn--secondary btn--sm">Unpublish</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.blogs.publish', $blog->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn--primary btn--sm">Publish</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog->id) }}" data-confirm="Delete this blog article permanently?">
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
            <div>
                <h2 class="h3">Blog Categories</h2>
                <p class="text-small">Create simple flat categories to organize educational articles.</p>
            </div>

            <div class="grid grid--2">
                <form method="POST" action="{{ route('admin.categories.store') }}" class="stack">
                    @csrf
                    <x-form-input name="name" label="New Category Name" :required="true" placeholder="e.g. Water Purifier Care" />
                    <x-form-input name="description" label="Short Description (Optional)" type="textarea" />
                    <div>
                        <x-button-primary type="submit" size="sm">Add Category</x-button-primary>
                    </div>
                </form>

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
            </div>
        </section>
    </div>
</x-layouts::admin>
