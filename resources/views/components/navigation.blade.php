@props([
    'items' => null,
])

@php
    $navItems = $items ?? [
        ['label' => 'Home', 'route' => 'public.home', 'active' => 'public.home'],
        ['label' => 'About', 'route' => 'public.about', 'active' => 'public.about'],
        ['label' => 'Products', 'route' => 'public.products', 'active' => 'public.products'],
        ['label' => 'Services', 'route' => 'public.services', 'active' => 'public.services'],
        ['label' => 'Blog', 'route' => 'public.blog.index', 'active' => 'public.blog.*'],
    ];
@endphp

<nav id="primary-navigation" class="site-nav" aria-label="Primary Navigation" data-nav-menu>
    <ul class="site-nav__list" id="desktop-nav">
        <li id="nav-hover-pill" class="nav-hover-pill" aria-hidden="true"></li>
        @foreach ($navItems as $item)
            @php
                $routeExists = isset($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']);
                $href = $routeExists ? route($item['route']) : null;
                $isCurrent = $routeExists && request()->routeIs($item['active'] ?? $item['route']);
            @endphp
            <li>
                @if ($href)
                    <a
                        href="{{ $href }}"
                        class="site-nav__link"
                        data-curtain
                        data-curtain-label="{{ $item['label'] }}"
                        @if ($isCurrent) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="site-nav__link site-nav__link--pending" aria-disabled="true">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="site-nav__cta">
        <x-contact-action
            channel="whatsapp"
            label="WhatsApp Us"
            message="Hello Aarav Enterprises, I would like to enquire about your RO water purifiers or services."
        />
        <x-contact-action
            channel="phone"
            label="Call Now"
        />
    </div>
</nav>
