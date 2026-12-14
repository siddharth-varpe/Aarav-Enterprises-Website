@props([
    'surface' => 'white',
    'spacing' => 'default',
    'width' => 'default',
    'eyebrow' => null,
    'heading' => null,
    'headingTag' => 'h2',
    'id' => null,
])

@php
    $surfaceClass = match ($surface) {
        'ice' => 'section--ice',
        'ice-tint' => 'section--ice-tint',
        'navy' => 'section--navy surface-dark',
        'navy-deep' => 'section--navy-deep surface-dark',
        'navy-secondary' => 'section--navy-secondary surface-dark',
        default => 'section--white',
    };

    $spacingClass = match ($spacing) {
        'compact' => 'section--compact',
        'spacious' => 'section--spacious',
        default => '',
    };

    $containerClass = match ($width) {
        'narrow' => 'container container--narrow',
        'wide' => 'container container--wide',
        default => 'container',
    };

    $allowedTags = ['h1', 'h2', 'h3', 'h4'];
    $tag = in_array($headingTag, $allowedTags, true) ? $headingTag : 'h2';
@endphp

<section @if ($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => trim("section {$surfaceClass} {$spacingClass}")]) }}>
    <div class="{{ $containerClass }}">
        @if ($eyebrow || $heading)
            <div class="section__header">
                @if ($eyebrow)
                    <span class="eyebrow">{{ $eyebrow }}</span>
                @endif
                @if ($heading)
                    <{{ $tag }}>{{ $heading }}</{{ $tag }}>
                @endif
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
