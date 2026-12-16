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

    <article class="section section--white">
        <div class="container container--narrow stack stack--lg">
            <header class="article-detail__header stack">
                @if (! empty($article['category']))
                    <span class="eyebrow">{{ $article['category'] }}</span>
                @endif

                <h1>{{ $article['title'] }}</h1>

                <div class="article-detail__meta text-small">
                    @if (! empty($article['author']))
                        <span>By {{ $article['author'] }}</span>
                    @endif
                    @if (! empty($article['published_at']))
                        <span>Published <time datetime="{{ $article['published_at'] }}">{{ $article['published_display'] ?? $article['published_at'] }}</time></span>
                    @endif
                    @if (! empty($article['updated_at']))
                        <span>Updated <time datetime="{{ $article['updated_at'] }}">{{ $article['updated_display'] ?? $article['updated_at'] }}</time></span>
                    @endif
                </div>
            </header>

            @if (! empty($article['excerpt']))
                <p class="text-lead">{{ $article['excerpt'] }}</p>
            @endif

            @if (! empty($article['featured_image']))
                <figure class="article-detail__figure curtain-img-box" data-motion="curtain">
                    <span class="img-veil" aria-hidden="true"></span>
                    <img
                        src="{{ asset($article['featured_image']) }}"
                        alt="{{ $article['image_alt'] ?? $article['title'] }}"
                        width="960"
                        height="540"
                        decoding="async"
                        class="media-frame__img"
                    >
                </figure>
            @endif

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
