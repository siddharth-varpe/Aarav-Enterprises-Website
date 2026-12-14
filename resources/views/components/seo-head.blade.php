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

@php
    $businessName = config('business.name', 'Aarav Enterprises');

    if (is_array($seo)) {
        $resolvedTitle = $seo['raw_title'] ?? $businessName;
        $resolvedDescription = $seo['description'] ?? ($businessName . ' - ' . config('business.category') . ' in Rahatani, Pune.');
        $resolvedCanonical = $seo['canonical'] ?? null;
        $resolvedRobots = $seo['robots'] ?? 'noindex, nofollow';
        $resolvedOgTitle = $seo['og_title'] ?? $resolvedTitle;
        $resolvedOgDescription = $seo['og_description'] ?? $resolvedDescription;
        $resolvedOgImage = $seo['og_image'] ?? null;
        $resolvedOgType = $seo['og_type'] ?? 'website';
    } else {
        $defaultTitle = $rawTitle ?: ($title ? "{$title} | {$businessName}" : "{$businessName} - " . config('business.category'));
        $resolvedTitle = ($pageSeo && ! empty($pageSeo->seo_title)) ? $pageSeo->seo_title : $defaultTitle;

        $defaultDescription = $description ?? ($businessName . ' - ' . config('business.category') . ' in Rahatani, Pune.');
        $resolvedDescription = ($pageSeo && ! empty($pageSeo->meta_description)) ? $pageSeo->meta_description : $defaultDescription;

        $indexingEnabled = (bool) config('seo.indexing_enabled', false);
        $resolvedCanonical = $indexingEnabled
            ? (($pageSeo && ! empty($pageSeo->canonical_url)) ? $pageSeo->canonical_url : ($canonical ?? url()->current()))
            : null;

        if (! $indexingEnabled) {
            $resolvedRobots = 'noindex, nofollow';
        } elseif ($pageSeo && $pageSeo->is_indexable === false) {
            $resolvedRobots = 'noindex, follow';
        } else {
            $resolvedRobots = $robots;
        }

        $resolvedOgTitle = $ogTitle ?? $resolvedTitle;
        $resolvedOgDescription = $ogDescription ?? $resolvedDescription;
        $resolvedOgImage = ($pageSeo && $pageSeo->ogImageUrl())
            ? $pageSeo->ogImageUrl()
            : ($ogImage ?? config('business.assets.default_og_image'));
        $resolvedOgType = $ogType;
    }
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDescription }}">
<meta name="robots" content="{{ $resolvedRobots }}">
@if ($resolvedCanonical)
<link rel="canonical" href="{{ $resolvedCanonical }}">
@endif

<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $resolvedOgType }}">
<meta property="og:site_name" content="{{ $businessName }}">
<meta property="og:title" content="{{ $resolvedOgTitle }}">
<meta property="og:description" content="{{ $resolvedOgDescription }}">
@if ($resolvedCanonical)
<meta property="og:url" content="{{ $resolvedCanonical }}">
@endif
@if ($resolvedOgImage)
<meta property="og:image" content="{{ $resolvedOgImage }}">
@endif

<meta name="twitter:card" content="{{ $resolvedOgImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $resolvedOgTitle }}">
<meta name="twitter:description" content="{{ $resolvedOgDescription }}">
@if ($resolvedOgImage)
<meta name="twitter:image" content="{{ $resolvedOgImage }}">
@endif

@if (! empty($schemaGraph))
<script type="application/ld+json">{!! json_encode($schemaGraph, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif

@stack('structured-data')
