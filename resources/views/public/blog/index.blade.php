<x-layouts::app
    title="Blog & Knowledge Centre"
    description="Educational articles and updates from Aarav Enterprises on RO water purifiers, maintenance awareness, and product guidance."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- SAMPLE-INSPIRED CLEAN LIGHT HERO --}}
    <section class="blog-editorial-hero sample-hero">
        <div class="container sample-hero__grid">
            <div class="sample-hero__copy">
                <span class="sample-hero__pill">
                    <span class="sample-hero__dot" aria-hidden="true"></span>
                    <span>Knowledge Centre</span>
                </span>
                <h1 class="sample-hero__title">Knowledge <span class="sample-hero__accent">Centre.</span><span class="sr-only"> RO Water Purification, Explained.</span></h1>
                <p class="sample-hero__lead">
                    Practical guides on RO water purifier maintenance, common troubleshooting topics, and choosing a suitable domestic unit.
                </p>
            </div>

            <div class="sample-hero__media">
                <figure class="sample-hero__frame">
                    <img
                        src="{{ asset('assets/images/blogs/ro-clean-drinking-water-tap.webp') }}"
                        sizes="(max-width: 63.99rem) 100vw, 44vw"
                        alt="Clear purified RO drinking water pouring from a stainless tap into a clean glass tumbler"
                        width="1280"
                        height="720"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                        class="sample-hero__img"
                    >
                    <span class="sample-hero__float-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                        </svg>
                        <span>RO Care &amp; Buying Guides</span>
                    </span>
                </figure>
            </div>
        </div>
    </section>

    {{-- FEATURED EDITORIAL & ARTICLE LISTING AREA --}}
    <x-section surface="ice">
        <div class="blog-filterbar" style="margin-bottom: var(--space-6);">
            <div class="blog-filterbar__row">
                @if (count($categories) > 0)
                    <nav class="catalogue-categories" aria-label="Blog Categories">
                        <a
                            href="{{ route('public.blog.index', array_filter(['q' => $searchQuery ?: null])) }}"
                            class="category-pill {{ empty($activeCategory) ? 'category-pill--active' : '' }}"
                            @if (empty($activeCategory)) aria-current="true" @endif
                        >
                            All Articles
                        </a>
                        @foreach ($categories as $category)
                            @php
                                $catName = is_array($category) ? $category['name'] : $category->name;
                                $catSlug = is_array($category) ? $category['slug'] : $category->slug;
                                $isSelected = isset($activeCategory) && $activeCategory->slug === $catSlug;
                            @endphp
                            <a
                                href="{{ route('public.blog.index', array_filter(['category' => $catSlug, 'q' => $searchQuery ?: null])) }}"
                                class="category-pill {{ $isSelected ? 'category-pill--active' : '' }}"
                                @if ($isSelected) aria-current="true" @endif
                            >
                                {{ $catName }}
                            </a>
                        @endforeach
                    </nav>
                @endif

                <form method="GET" action="{{ route('public.blog.index') }}" class="blog-search-form" role="search" aria-label="Search Knowledge Centre Articles">
                    @if (! empty($activeCategory))
                        <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                    @endif
                    <label for="blog-search-input" class="sr-only">Search articles</label>
                    <input
                        id="blog-search-input"
                        type="search"
                        name="q"
                        value="{{ $searchQuery ?? '' }}"
                        placeholder="Search guides & topics..."
                        maxlength="120"
                        class="form-control"
                    >
                    <button type="submit" class="btn btn--primary btn--sm">Search</button>
                </form>
            </div>

                @if (! empty($searchQuery) || ! empty($activeCategory))
                    <div class="cluster" style="margin-top: var(--space-3);">
                        <span class="text-small">
                            @if (! empty($searchQuery))
                                Filtered by &ldquo;<strong>{{ $searchQuery }}</strong>&rdquo;
                            @endif
                            @if (! empty($activeCategory))
                                in <strong>{{ $activeCategory->name }}</strong>
                            @endif
                        </span>
                        <a href="{{ route('public.blog.index') }}" class="catalogue-shopbar__reset">Reset filters</a>
                    </div>
                @endif
            </div>

        @if ($featuredArticle || count($articles) > 0)
            <div class="stack stack--lg">
                @if ($featuredArticle)
                    <article class="magazine-lead reflect-card">
                        <div class="magazine-lead__media curtain-img-box" data-motion="curtain">
                            <span class="img-veil" aria-hidden="true"></span>
                            @if (! empty($featuredArticle['featured_image']))
                                <img
                                    src="{{ asset($featuredArticle['featured_image']) }}"
                                    alt="{{ $featuredArticle['image_alt'] ?? $featuredArticle['title'] }}"
                                    width="960"
                                    height="600"
                                    loading="eager"
                                    fetchpriority="high"
                                    decoding="sync"
                                    class="magazine-lead__img"
                                >
                            @else
                                <div class="magazine-lead__placeholder" aria-hidden="true">
                                    <span>Aarav Enterprises Featured Guide</span>
                                </div>
                            @endif
                        </div>

                        <div class="magazine-lead__body stack" data-motion="slide-right">
                            <div class="cluster">
                                <span class="product-tag product-tag--featured">Featured Article</span>
                                @if (! empty($featuredArticle['category']))
                                    <span class="eyebrow">{{ $featuredArticle['category'] }}</span>
                                @endif
                            </div>

                            <h2 class="magazine-lead__title">
                                <a href="{{ route('public.blog.show', ['slug' => $featuredArticle['slug']]) }}" data-curtain data-curtain-label="Knowledge Centre">
                                    {{ $featuredArticle['title'] }}
                                </a>
                            </h2>

                            @if (! empty($featuredArticle['excerpt']))
                                <p class="text-body">{{ $featuredArticle['excerpt'] }}</p>
                            @endif

                            <div class="magazine-lead__footer">
                                @if (! empty($featuredArticle['published_at']))
                                    <time datetime="{{ $featuredArticle['published_at'] }}" class="text-small">
                                        Published {{ $featuredArticle['published_at'] }}
                                    </time>
                                @endif
                                <x-button-primary :href="route('public.blog.show', ['slug' => $featuredArticle['slug']])" size="sm" data-curtain data-curtain-label="Knowledge Centre">
                                    Read Article
                                </x-button-primary>
                            </div>
                        </div>
                    </article>
                @endif

                @if (count($articles) > 0)
                    @php
                        $blogMotions = ['converge-bl', 'converge-bottom', 'converge-br'];
                    @endphp
                    <div class="grid blog-article-grid">
                        @foreach ($articles as $article)
                            <x-article-card :article="$article" :data-motion="$blogMotions[$loop->index % count($blogMotions)]" />
                        @endforeach
                    </div>
                @endif

                @if (method_exists($articles, 'links'))
                    <nav class="pagination-bar" aria-label="Blog Pagination">
                        {{ $articles->links() }}
                    </nav>
                @endif
            </div>
        @elseif (! empty($searchQuery) || ! empty($activeCategory))
            <div class="catalogue-no-results stack">
                <h2>No Matching Articles Found</h2>
                <p class="text-body">
                    No published articles matched your search or category selection.
                </p>
                <div>
                    <x-button-primary :href="route('public.blog.index')">Show All Articles</x-button-primary>
                </div>
            </div>
        @else
            <div class="blog-empty">
                <div class="blog-empty__main stack">
                    <span class="eyebrow">Editorial Space Prepared</span>
                    <h2>Articles Are Being Prepared for Publication</h2>
                    <p class="text-body">
                        The Aarav Enterprises Knowledge Centre is ready to publish helpful, owner-reviewed articles for RO water purifier customers in Rahatani and Pune. No placeholder or automatically generated posts are displayed here.
                    </p>
                    <p class="text-body">
                        If you have an immediate question about buying an RO water purifier or arranging repair or servicing, please reach out to us directly.
                    </p>
                    <div class="contact-actions">
                        <x-contact-action
                            channel="whatsapp"
                            label="Ask on WhatsApp"
                            message="Hello Aarav Enterprises, I have a question about an RO water purifier."
                        />
                        <x-contact-action channel="phone" label="Call Now" />
                    </div>
                </div>

                <aside class="blog-empty__aside card">
                    <span class="eyebrow">Planned Topics</span>
                    <h3>What This Section Will Cover</h3>
                    <ul class="schema-list">
                        <li>Understanding RO purifier enquiries</li>
                        <li>Preparing for RO repair or servicing</li>
                        <li>General water purifier care awareness</li>
                        <li>Local updates from Aarav Enterprises</li>
                    </ul>
                </aside>
            </div>
        @endif
    </x-section>

    {{-- CONTACT CTA --}}
    <x-section surface="navy">
        <div class="cta-banner" data-motion="unfold-3d">
            <div class="stack">
                <span class="eyebrow">Direct Assistance</span>
                <h2>Have a Question Right Now?</h2>
                <p class="text-lead">
                    Contact Aarav Enterprises directly by WhatsApp or phone for RO purifier product or service enquiries.
                </p>
            </div>
            <div class="contact-actions">
                <x-contact-action
                    channel="whatsapp"
                    label="WhatsApp Us"
                    message="Hello Aarav Enterprises, I would like to ask about RO water purifier sales or service."
                />
                <x-contact-action channel="phone" label="Call Now" />
            </div>
        </div>
    </x-section>
</x-layouts::app>
