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
    <link rel="preload" href="{{ asset('assets/fonts/jakarta-700.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="{{ asset('assets/fonts/inter-400.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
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
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <x-header />

    <main id="main-content" class="site-main" tabindex="-1">
        {{ $slot }}
    </main>

    <x-footer />

    <x-mobile-contact-bar />

    @stack('scripts')
</body>
</html>
