@props([
    'article',
])

@php
    $title = is_array($article) ? ($article['title'] ?? '') : ($article->title ?? '');
    $slug = is_array($article) ? ($article['slug'] ?? '') : ($article->slug ?? '');
    $excerpt = is_array($article) ? ($article['excerpt'] ?? '') : ($article->excerpt ?? '');
    $featuredImage = is_array($article) ? ($article['featured_image'] ?? null) : ($article->featured_image ?? null);
    $imageAlt = is_array($article) ? ($article['image_alt'] ?? $title) : ($article->image_alt ?? $title);
    $category = is_array($article) ? ($article['category'] ?? null) : ($article->category ?? null);
    $author = is_array($article) ? ($article['author'] ?? null) : ($article->author ?? null);
    $publishedAt = is_array($article) ? ($article['published_at'] ?? null) : ($article->published_at ?? null);
    $articleUrl = \Illuminate\Support\Facades\Route::has('public.blog.show') && $slug
        ? route('public.blog.show', ['slug' => $slug])
        : '#';
@endphp

<article {{ $attributes->merge(['class' => 'article-card reflect-card']) }}>
    <div class="article-card__media">
        @if ($featuredImage)
            <img
                src="{{ asset($featuredImage) }}"
                alt="{{ $imageAlt }}"
                width="640"
                height="380"
                loading="lazy"
                decoding="async"
                class="article-card__img"
            >
        @else
            <div class="article-card__placeholder" aria-hidden="true">
                <svg viewBox="0 0 240 140" fill="none">
                    <rect x="16" y="16" width="208" height="108" stroke="#94B3C7" stroke-width="1.25" />
                    <path d="M120 42C120 42 104 61 104 71A16 16 0 0 0 136 71C136 61 120 42 120 42Z" stroke="#0D75AE" stroke-width="1.5" fill="#EAF3F8" />
                </svg>
            </div>
        @endif
    </div>

    <div class="article-card__content">
        @if ($category)
            <span class="eyebrow">{{ $category }}</span>
        @endif

        <h3 class="article-card__title">
            <a href="{{ $articleUrl }}" class="article-card__link" data-curtain data-curtain-label="Knowledge Centre">{{ $title }}</a>
        </h3>

        @if ($excerpt)
            <p class="text-body">{{ $excerpt }}</p>
        @endif

        @if ($author || $publishedAt)
            <div class="article-card__meta text-small">
                @if ($author)
                    <span>{{ $author }}</span>
                @endif
                @if ($publishedAt)
                    <time datetime="{{ $publishedAt }}">{{ $publishedAt }}</time>
                @endif
            </div>
        @endif
    </div>
</article>
