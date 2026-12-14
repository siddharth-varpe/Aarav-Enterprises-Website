<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <x-favicons />
    <title>Admin Login | {{ config('business.name', 'Aarav Enterprises') }}</title>
    @vite(['resources/css/admin.css'])
</head>
<body class="admin-auth-shell">
    <main class="admin-auth-card stack stack--lg">
        <div class="stack stack--sm">
            <x-brand-lockup surface="light" :compact="true" :show-tagline="false" />
            <h1 class="h2">Administrator Sign In</h1>
            <p class="text-small">
                Sign in to manage products, categories, blog articles, and page SEO settings.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="stack">
            @csrf

            <x-form-input
                name="email"
                label="Administrator Email"
                type="email"
                :required="true"
                autocomplete="username"
                placeholder="admin@example.com"
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                :required="true"
                autocomplete="current-password"
            />

            <label class="checkbox-row">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Keep me signed in on this device</span>
            </label>

            <x-button-primary type="submit" size="lg" style="width: 100%;">
                Sign In to Admin Panel
            </x-button-primary>
        </form>

        <div style="padding-top: var(--space-3); border-top: 1px solid var(--color-border-subtle);">
            <a href="{{ route('public.home') }}" class="text-small">&larr; Return to Public Website</a>
        </div>
    </main>
</body>
</html>
