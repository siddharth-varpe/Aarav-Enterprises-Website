@props([
    'variant' => 'default',
    'eyebrow' => null,
    'title' => null,
    'headingTag' => 'h3',
])

@php
    $variantClass = match ($variant) {
        'ice' => 'card--ice',
        'navy' => 'card--navy surface-dark',
        default => '',
    };

    $allowedTags = ['h2', 'h3', 'h4'];
    $tag = in_array($headingTag, $allowedTags, true) ? $headingTag : 'h3';
@endphp

<article {{ $attributes->merge(['class' => trim("card {$variantClass}")]) }}>
    @if ($eyebrow || $title)
        <header class="card__header">
            @if ($eyebrow)
                <span class="eyebrow">{{ $eyebrow }}</span>
            @endif
            @if ($title)
                <{{ $tag }} class="card__title">{{ $title }}</{{ $tag }}>
            @endif
        </header>
    @endif

    <div class="card__body">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="card__footer">
            {{ $footer }}
        </footer>
    @endisset
</article>
