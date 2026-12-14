@props([
    'href' => null,
    'surface' => 'light', // 'light' | 'dark'
    'compact' => false,
    'showTagline' => true,
    'ariaLabel' => null,
])

@php
    $businessName = config('business.name', 'Aarav Enterprises');
    $category = config('business.category', 'RO Water Purifier Sales and Services');
    $logoPath = $compact
        ? config('business.assets.logo_compact', 'assets/brand/aarav-enterprises-logo-compact.png')
        : config('business.assets.logo_light', 'assets/brand/aarav-enterprises-logo.png');
    $isDark = $surface === 'dark';
    $wrapperClasses = trim('brand-mark ' . ($isDark ? 'brand-mark--inverse ' : '') . ($compact ? 'brand-mark--compact' : ''));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $wrapperClasses]) }} @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif>
@else
    <div {{ $attributes->merge(['class' => $wrapperClasses]) }}>
@endif
        <span class="{{ $isDark ? 'brand-mark__logo-frame' : 'brand-mark__logo-wrap' }}">
            <img
                src="{{ asset($logoPath) }}"
                alt="{{ $businessName }} logo"
                width="{{ $compact ? 28 : 34 }}"
                height="{{ $compact ? 40 : 48 }}"
                class="brand-mark__logo"
                decoding="async"
            >
        </span>
        <span class="brand-mark__text">
            <span class="brand-mark__name">{{ $businessName }}</span>
            @if ($showTagline)
                <span class="brand-mark__tagline">{{ $category }}</span>
            @endif
        </span>
@if ($href)
    </a>
@else
    </div>
@endif
