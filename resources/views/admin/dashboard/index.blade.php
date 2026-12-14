<x-layouts::admin
    title="Dashboard"
    :breadcrumbs="[['label' => 'Dashboard']]"
>
    <div class="admin-page-head">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="text-small">Overview of Aarav Enterprises blog content and SEO management.</p>
        </div>

        <div class="cluster">
            <x-button-primary :href="route('admin.products.create')">Add Product</x-button-primary>
            <x-button-secondary :href="route('admin.blogs.create')">Create New Blog</x-button-secondary>
            <x-button-secondary :href="route('admin.page-seo.index')">Manage Page SEO</x-button-secondary>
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

        <div class="grid grid--2">
            {{-- Recent Activity --}}
            <section class="admin-panel stack">
                <div class="admin-page-head" style="margin-bottom: 0;">
                    <h2 class="h3">Recent Articles</h2>
                    <a href="{{ route('admin.blogs.index') }}" class="text-small">View All</a>
                </div>

                @if ($recentBlogs->count() > 0)
                    <div class="admin-table-wrap">
                        <table class="admin-table">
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
                                            <strong>{{ $post->title }}</strong>
                                            @if ($post->category)
                                                <div class="text-small">{{ $post->category->name }}</div>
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

            {{-- Quick Actions --}}
            <section class="admin-panel stack">
                <h2 class="h3">Quick Actions</h2>
                <div class="stack">
                    <a href="{{ route('admin.products.index') }}" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">Manage RO Products</strong>
                            <span class="text-small">Add, edit, upload photographs, configure specs, and publish RO water purifiers.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.product-categories.index') }}" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">Product Categories</strong>
                            <span class="text-small">Organize active public product filter categories and ordering.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">Create New Blog</strong>
                            <span class="text-small">Write a new article, upload a featured image, and configure article SEO.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.blogs.index') }}" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">Manage Blogs</strong>
                            <span class="text-small">Search, filter, preview, publish, or unpublish existing articles.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.page-seo.index') }}" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">Manage Page SEO</strong>
                            <span class="text-small">Edit SEO titles, meta descriptions, and keywords for the 5 public pages.</span>
                        </div>
                    </a>
                    <a href="{{ route('public.home') }}" target="_blank" rel="noopener noreferrer" class="feature-row" style="text-decoration: none;">
                        <div class="stack stack--sm">
                            <strong style="color: var(--color-navy-primary);">View Public Website</strong>
                            <span class="text-small">Open the live public homepage in a new browser tab.</span>
                        </div>
                    </a>
                </div>
            </section>
        </div>

        {{-- Google Maps & Live Reviews Configuration Status (Read-Only, Keys Never Exposed) --}}
        <section class="admin-panel stack" aria-label="Google Maps & Reviews Integration Status">
            <div class="admin-page-head" style="margin-bottom: 0;">
                <div>
                    <h2 class="h3">Google Maps &amp; Customer Reviews Integration</h2>
                    <p class="text-small">Environment configuration status for the interactive map and Google Places API. API keys stay server-side in <code>.env</code>.</p>
                </div>
            </div>

            <div class="admin-stats">
                <div class="admin-stat">
                    <span class="admin-stat__label">Google Place ID</span>
                    <div>
                        <span class="badge {{ $googleStatus['place_id_configured'] ? 'badge--published' : 'badge--draft' }}">
                            {{ $googleStatus['place_id_configured'] ? 'Configured' : 'Not Configured' }}
                        </span>
                    </div>
                </div>
                <div class="admin-stat">
                    <span class="admin-stat__label">Google Maps Embed</span>
                    <div>
                        <span class="badge {{ $googleStatus['embed_configured'] ? 'badge--published' : 'badge--draft' }}">
                            {{ $googleStatus['embed_configured'] ? 'Configured' : 'Not Configured' }}
                        </span>
                    </div>
                </div>
                <div class="admin-stat">
                    <span class="admin-stat__label">Google Places API Key</span>
                    <div>
                        <span class="badge {{ $googleStatus['places_api_configured'] ? 'badge--published' : 'badge--draft' }}">
                            {{ $googleStatus['places_api_configured'] ? 'Configured' : 'Not Configured' }}
                        </span>
                    </div>
                </div>
                <div class="admin-stat">
                    <span class="admin-stat__label">Live Google Reviews</span>
                    <div>
                        <span class="badge {{ $googleStatus['reviews_enabled'] ? 'badge--published' : 'badge--draft' }}">
                            {{ $googleStatus['reviews_enabled'] ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                </div>
            </div>

            @if (! empty($googleStatus['last_status']))
                <p class="text-small">
                    Last Places API request check:
                    <strong>{{ ($googleStatus['last_status']['ok'] ?? false) ? 'Succeeded' : 'Unavailable' }}</strong>
                    @if (! empty($googleStatus['last_status']['http_status']))
                        (HTTP {{ $googleStatus['last_status']['http_status'] }})
                    @endif
                    @if (! empty($googleStatus['last_status']['checked_at']))
                        - {{ $googleStatus['last_status']['checked_at'] }}
                    @endif
                </p>
            @endif
        </section>
    </div>
</x-layouts::admin>
