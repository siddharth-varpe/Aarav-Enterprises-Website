@props([
    'title' => 'Admin',
    'breadcrumbs' => [],
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-favicons />
    <title>{{ $title }} | {{ config('business.name', 'Aarav Enterprises') }} Admin</title>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('head')
</head>
<body class="admin-workspace">
    <a href="#admin-main" class="skip-link">Skip to main content</a>
    <aside class="admin-sidebar surface-dark" id="admin-sidebar" data-admin-sidebar aria-label="Administrative Navigation">
        <div class="admin-sidebar__brand">
            <x-brand-lockup
                :href="route('admin.dashboard')"
                surface="dark"
                :compact="true"
                :show-tagline="false"
                aria-label="Aarav Enterprises Admin Dashboard"
            />
            <span class="admin-sidebar__sub">Product, Content &amp; SEO Admin</span>
        </div>

        <ul class="admin-sidebar__nav">
            <li>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                >
                    Dashboard
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.blogs.index') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.blogs.index') || request()->routeIs('admin.blogs.edit')) aria-current="page" @endif
                >
                    Manage Blogs
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.blogs.create') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.blogs.create')) aria-current="page" @endif
                >
                    Create New Blog
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.products.index') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                >
                    Manage Products
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.product-categories.index') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.product-categories.*')) aria-current="page" @endif
                >
                    Product Categories
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.page-seo.index') }}"
                    class="admin-sidebar__link"
                    @if (request()->routeIs('admin.page-seo.*')) aria-current="page" @endif
                >
                    Page SEO Settings
                </a>
            </li>
        </ul>

        <div class="admin-sidebar__footer">
            <a href="{{ route('public.home') }}" target="_blank" rel="noopener noreferrer" class="admin-sidebar__link">
                View Public Website
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn--secondary btn--secondary-inverse btn--sm" style="width: 100%;">
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-body">
        <header class="admin-header">
            <div class="admin-header__inner">
                <div class="admin-header__left">
                    <button
                        type="button"
                        class="nav-toggle admin-mobile-toggle"
                        aria-expanded="false"
                        aria-controls="admin-sidebar"
                        data-admin-nav-toggle
                    >
                        <span>Menu</span>
                    </button>

                    <div>
                        @if (count($breadcrumbs) > 0)
                            <nav class="admin-breadcrumb" aria-label="Admin Breadcrumb">
                                @foreach ($breadcrumbs as $crumb)
                                    @if (! empty($crumb['url']) && ! $loop->last)
                                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                                        <span aria-hidden="true">/</span>
                                    @else
                                        <span>{{ $crumb['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                        <strong style="color: var(--color-navy-primary);">{{ $title }}</strong>
                    </div>
                </div>

                <div class="admin-header__user">
                    <span class="text-small">{{ auth()->user()?->name }}</span>
                </div>
            </div>
        </header>

        <main id="admin-main" class="admin-main" tabindex="-1">
            @if (session('status'))
                <div class="notice" role="status" style="margin-bottom: var(--space-6);">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="notice notice--error" role="alert" style="margin-bottom: var(--space-6);">
                    <strong>Please review the highlighted fields:</strong>
                    <ul style="margin-top: var(--space-2); padding-left: var(--space-5);">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>
</html>
