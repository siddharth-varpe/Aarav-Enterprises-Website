@props([
    'code' => 'Error',
    'title' => 'An error occurred',
    'message' => 'Please try again or contact Aarav Enterprises directly.',
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <x-favicons />
    <title>{{ $code }} - {{ $title }} | {{ config('business.name', 'Aarav Enterprises') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-shell">
    <main class="site-main section section--ice" style="display: flex; align-items: center;">
        <div class="container container--narrow">
            <div class="card">
                <x-brand-lockup :href="url('/')" surface="light" :compact="true" :show-tagline="false" />
                <span class="eyebrow">HTTP {{ $code }}</span>
                <h1>{{ $title }}</h1>
                <p class="text-body">{{ $message }}</p>
                <div class="cluster">
                    <x-button-primary :href="url('/')">Return Home</x-button-primary>
                    <x-contact-action channel="phone" />
                </div>
            </div>
        </div>
    </main>
</body>
</html>
