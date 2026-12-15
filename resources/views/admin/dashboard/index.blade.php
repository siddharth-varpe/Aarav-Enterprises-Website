<x-layouts::admin
    title="Dashboard"
    :breadcrumbs="[['label' => 'Dashboard']]"
>
    <div class="admin-page-head">
        <div>
            <h1>Admin Dashboard</h1>
        </div>
    </div>

    <div class="stack stack--lg">
        {{-- Product Catalogue Summary --}}
        <section aria-label="Product Catalogue Statistics" class="admin-stats">
            <div class="admin-stat">
                <span class="admin-stat__label">Total Products</span>
                <span class="admin-stat__value">{{ $productStats['total'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Published Products</span>
                <span class="admin-stat__value">{{ $productStats['published'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Draft Products</span>
                <span class="admin-stat__value">{{ $productStats['drafts'] }}</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat__label">Featured Products</span>
                <span class="admin-stat__value">{{ $productStats['featured'] }}</span>
            </div>
        </section>

        {{-- Blog Summary Statistics --}}
        <section aria-label="Blog Summary Statistics" class="admin-stats">
            <div class="admin-stat">
                <span class="admin-stat__label">Total Articles</span>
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
                <span class="admin-stat__label">Updated (7 Days)</span>
                <span class="admin-stat__value">{{ $stats['recently_updated'] }}</span>
            </div>
        </section>

        {{-- Recent Activity --}}
        <section class="admin-panel stack">
                <div class="admin-page-head" style="margin-bottom: 0;">
                    <h2 class="h3">Recent Articles</h2>
                    <a href="{{ route('admin.blogs.index') }}" class="text-small">View All</a>
                </div>

                @if ($recentBlogs->count() > 0)
                    <div class="admin-table-wrap">
                        <table class="admin-table admin-table--recent">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentBlogs as $post)
                                    <tr>
                                        <td>
                                            <strong class="admin-article-title">{{ $post->title }}</strong>
                                            @if ($post->category)
                                                <div class="text-small admin-article-cat">{{ $post->category->name }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($post->status === 'published' && $post->published_at?->isFuture())
                                                <span class="badge badge--scheduled">Scheduled</span>
                                            @elseif ($post->status === 'published')
                                                <span class="badge badge--published">Published</span>
                                            @else
                                                <span class="badge badge--draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-small tabular-nums">{{ $post->updated_at?->format('d M Y, H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.blogs.edit', $post->id) }}" class="btn btn--secondary btn--sm">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="notice">
                        <p class="text-body">
                            No blog articles have been created yet. Start by writing your first RO purifier article.
                        </p>
                        <div style="margin-top: var(--space-3);">
                            <x-button-primary :href="route('admin.blogs.create')" size="sm">Create First Article</x-button-primary>
                        </div>
                    </div>
                @endif
            </section>
    </div>
</x-layouts::admin>
