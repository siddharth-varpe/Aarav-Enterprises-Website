@php
    $businessName = config('business.name', 'Aarav Enterprises');
    $phoneDisplay = config('business.contact.phone_display');
    $phoneHref = config('business.contact.phone_href');
    $email = config('business.contact.email');
    $emailHref = config('business.contact.email_href');
    $homeUrl = \Illuminate\Support\Facades\Route::has('public.home') ? route('public.home') : url('/');
@endphp

<header class="site-header">
    <div class="site-header__utility">
        <div class="container site-header__utility-inner">
            <span class="site-header__location site-header__utility-item">
                <svg class="site-header__utility-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <span class="site-header__location-short">Rahatani, Pune</span>
                <span class="site-header__location-full">{{ config('business.address.line_2') }}, {{ config('business.address.city') }} {{ config('business.address.postal_code') }}</span>
            </span>
            <div class="site-header__utility-links">
                <a href="{{ $phoneHref }}" class="site-header__utility-item tabular-nums">
                    <svg class="site-header__utility-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <span>{{ $phoneDisplay }}</span>
                </a>
                <span class="site-header__utility-sep" aria-hidden="true">|</span>
                <a href="{{ $emailHref }}" class="site-header__utility-item site-header__utility-email">
                    <svg class="site-header__utility-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span>{{ $email }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="container site-header__bar">
        <x-brand-lockup
            :href="$homeUrl"
            surface="light"
            :aria-label="$businessName . ' - Home'"
            data-curtain
            data-curtain-label="Home"
        />

        <div class="site-header__mobile-actions">
            <a
                href="{{ $phoneHref }}"
                class="header-mobile-action"
                aria-label="Call {{ $businessName }} on {{ $phoneDisplay }}"
            >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
            </a>

            <button
                type="button"
                class="nav-toggle"
                aria-expanded="false"
                aria-controls="primary-navigation"
                aria-label="Toggle navigation menu"
                data-nav-toggle
            >
                <svg class="nav-toggle__icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" aria-hidden="true">
                    <line x1="3" y1="8.5" x2="21" y2="8.5" />
                    <line x1="3" y1="15.5" x2="21" y2="15.5" />
                </svg>
                <svg class="nav-toggle__icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" aria-hidden="true">
                    <line x1="5" y1="5" x2="19" y2="19" />
                    <line x1="19" y1="5" x2="5" y2="19" />
                </svg>
                <span class="sr-only">Menu</span>
            </button>
        </div>

        <x-navigation />
    </div>
</header>
