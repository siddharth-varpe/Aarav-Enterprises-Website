@php
    $v = config('business.assets.favicon_version', '1');
@endphp
<link rel="icon" type="image/x-icon" href="{{ asset('assets/brand/favicon.ico') }}?v={{ $v }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/brand/favicon-16x16.png') }}?v={{ $v }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/brand/favicon-32x32.png') }}?v={{ $v }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/brand/favicon-48x48.png') }}?v={{ $v }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/brand/apple-touch-icon.png') }}?v={{ $v }}">
