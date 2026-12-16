@props([
    'title' => null,
    'rawTitle' => null,
    'description' => null,
    'canonical' => null,
    'robots' => 'index, follow',
    'ogTitle' => null,
    'ogDescription' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'pageSeo' => null,
    'seo' => null,
    'schemaGraph' => null,
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preload" href="{{ asset('assets/fonts/ibm-plex-sans-variable.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    <x-favicons />

    <x-seo-head
        :title="$title"
        :raw-title="$rawTitle"
        :description="$description"
        :canonical="$canonical"
        :robots="$robots"
        :og-title="$ogTitle"
        :og-description="$ogDescription"
        :og-image="$ogImage"
        :og-type="$ogType"
        :page-seo="$pageSeo"
        :seo="$seo"
        :schema-graph="$schemaGraph"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="site-shell">
    {{-- Single Full-Screen Loading Page (Logo + Business Name, once per session) --}}
    <div id="launch-preloader" class="launch-preloader" aria-hidden="true">
        <div id="launch-center" class="launch-emblem">
            <span class="launch-logo-frame">
                <img
                    src="{{ asset(config('business.assets.logo_light', 'assets/brand/aarav-enterprises-logo.png')) }}"
                    alt=""
                    width="56"
                    height="78"
                    class="launch-logo"
                    decoding="sync"
                >
            </span>
            <span class="launch-brand">{{ config('business.name', 'Aarav Enterprises') }}</span>
        </div>
    </div>

    {{-- Single-Page Transition Overlay (Logo + Business Name) --}}
    <div id="curtain-overlay" class="curtain-overlay" aria-hidden="true">
        <div id="curtain-center" class="curtain-emblem">
            <span class="launch-logo-frame">
                <img
                    src="{{ asset(config('business.assets.logo_light', 'assets/brand/aarav-enterprises-logo.png')) }}"
                    alt=""
                    width="52"
                    height="72"
                    class="launch-logo"
                    decoding="async"
                >
            </span>
            <span class="launch-brand">{{ config('business.name', 'Aarav Enterprises') }}</span>
            <span id="curtain-label" class="curtain-emblem__eyebrow">{{ config('business.name', 'Aarav Enterprises') }}</span>
        </div>
    </div>

    <a href="#main-content" class="skip-link">Skip to main content</a>

    <x-header />

    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>

    <main id="main-content" class="site-main" tabindex="-1">
        {{ $slot }}
    </main>

    <x-footer />

    <button
        type="button"
        id="back-top-btn"
        class="back-top-btn"
        aria-label="Scroll back to top"
        title="Back to Top"
    >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="18 15 12 9 6 15" />
        </svg>
    </button>

    <x-mobile-contact-bar />

    @stack('scripts')
</body>
</html>
