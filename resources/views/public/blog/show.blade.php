@php
    $isPreview = $isAdminPreview ?? false;
    $resolvedRobots = $isPreview
        ? 'noindex, nofollow'
        : (($article['is_indexable'] ?? true) ? 'index, follow' : 'noindex, follow');
@endphp

<x-layouts::app
    :title="! empty($article['seo_title']) ? null : ($article['title'] ?? 'Blog Article')"
    :raw-title="! empty($article['seo_title']) ? $article['seo_title'] : null"
    :description="$article['meta_description'] ?? ($article['excerpt'] ?? null)"
    :canonical="$article['canonical_url'] ?? null"
    :robots="$resolvedRobots"
    :og-image="$article['og_image'] ?? (! empty($article['featured_image']) ? asset($article['featured_image']) : null)"
    og-type="article"
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    @if ($isPreview)
        <div class="section section--compact section--ice" role="status">
            <div class="container" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: var(--space-3);">
                <span>
                    <strong>Administrator Preview</strong> - Current Status: <code>{{ ucfirst($blogStatus ?? 'draft') }}</code> (<code>noindex, nofollow</code>)
                </span>
                @if (! empty($blogId))
                    <x-button-secondary :href="route('admin.blogs.edit', $blogId)" size="sm">Return to Editor</x-button-secondary>
                @endif
            </div>
        </div>
    @endif

    @php
        $wordCount = str_word_count(strip_tags((string) ($article['body'] ?? '')));
        $readMinutes = max(1, (int) ceil($wordCount / 180));
        $heroImagePath = ! empty($article['featured_image'])
            ? $article['featured_image']
            : 'assets/images/blogs/ro-clean-drinking-water-tap.webp';
        $heroImageAlt = $article['image_alt'] ?? ($article['title'] ?? 'RO Water Purifier Guide');
    @endphp

    <section class="blog-article-hero sample-hero">
        <div class="container sample-hero__grid">
            <div class="sample-hero__copy">
                <div class="blog-article-hero__top-bar">
                    <a href="{{ route('public.blog.index') }}" class="blog-article-hero__back" data-curtain data-curtain-label="Knowledge Centre">
                        &larr; Articles
                    </a>
                    <span class="sample-hero__pill">
                        <span class="sample-hero__dot" aria-hidden="true"></span>
                        <span>{{ ! empty($article['category']) ? $article['category'] : 'Knowledge Centre' }}</span>
                    </span>
                </div>

                <h1 class="sample-hero__title sample-hero__title--article">{{ $article['title'] }}</h1>

                @if (! empty($article['excerpt']))
                    <p class="sample-hero__lead">{{ $article['excerpt'] }}</p>
                @endif

                <div class="blog-article-hero__meta">
                    @if (! empty($article['author']))
                        <span>By <strong>{{ $article['author'] }}</strong></span>
                    @endif
                    @if (! empty($article['published_at']))
                        <span>Published <time datetime="{{ $article['published_at'] }}">{{ $article['published_display'] ?? $article['published_at'] }}</time></span>
                    @endif
                    @if (! empty($article['updated_at']))
                        <span>Updated <time datetime="{{ $article['updated_at'] }}">{{ $article['updated_display'] ?? $article['updated_at'] }}</time></span>
                    @endif
                </div>
            </div>

            <div class="sample-hero__media">
                <figure class="sample-hero__frame">
                    <img
                        src="{{ asset($heroImagePath) }}"
                        sizes="(max-width: 63.99rem) 100vw, 44vw"
                        alt="{{ $heroImageAlt }}"
                        width="1280"
                        height="720"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                        class="sample-hero__img"
                    >
                    <span class="sample-hero__float-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>{{ $readMinutes }} min read</span>
                    </span>
                </figure>
            </div>
        </div>
    </section>

    <article class="section section--white">
        <div class="container container--narrow stack stack--lg">
            <div class="article-detail__body stack">
                {!! $article['body'] ?? '' !!}
            </div>

            <footer class="article-detail__footer card card--ice tilt-card" data-motion="converge-bottom">
                <div class="stack stack--sm">
                    <span class="eyebrow">Need Assistance?</span>
                    <h3>Enquire With Aarav Enterprises</h3>
                    <p class="text-body">
                        Contact us for RO water purifier product information or service enquiries in Rahatani, Pune.
                    </p>
                </div>
                <div class="contact-actions">
                    <x-contact-action
                        channel="whatsapp"
                        label="WhatsApp Us"
                        message="Hello Aarav Enterprises, I read your article and would like to enquire."
                    />
                    <x-contact-action channel="phone" label="Call Now" />
                    <x-button-secondary :href="route('public.products')" data-curtain data-curtain-label="RO Water Purifiers">RO Products</x-button-secondary>
                    <x-button-secondary :href="route('public.services')" data-curtain data-curtain-label="Repair & Services">RO Services</x-button-secondary>
                </div>
            </footer>
        </div>
    </article>

    @if (! empty($relatedArticles) && count($relatedArticles) > 0)
        <x-section
            surface="ice"
            eyebrow="Continue Reading"
            heading="Related Articles"
        >
            @php
                $relMotions = ['converge-bl', 'converge-bottom', 'converge-br'];
            @endphp
            <div class="grid grid--3">
                @foreach ($relatedArticles as $related)
                    <x-article-card :article="$related" :data-motion="$relMotions[$loop->index % count($relMotions)]" />
                @endforeach
            </div>
        </x-section>
    @endif
</x-layouts::app>
