@php
    $businessName = config('business.name', 'Aarav Enterprises');
    $category = config('business.category');
    $address = config('business.address');
    $contact = config('business.contact');
    $homeUrl = \Illuminate\Support\Facades\Route::has('public.home') ? route('public.home') : url('/');

    $footerLinks = [
        ['label' => 'Home', 'route' => 'public.home'],
        ['label' => 'About', 'route' => 'public.about'],
        ['label' => 'Products', 'route' => 'public.products'],
        ['label' => 'Services', 'route' => 'public.services'],
        ['label' => 'Blog', 'route' => 'public.blog.index'],
    ];
@endphp

<footer class="site-footer surface-dark">
    <div class="container">
        <div class="site-footer__grid">
            <div class="stack">
                <x-brand-lockup
                    :href="$homeUrl"
                    surface="dark"
                    :aria-label="$businessName . ' - Home'"
                    data-curtain
                    data-curtain-label="Home"
                />

                <address class="text-small site-footer__address">
                    {{ $address['line_1'] }},<br>
                    {{ $address['line_2'] }},<br>
                    {{ $address['city'] }}, {{ $address['state'] }} {{ $address['postal_code'] }}.
                </address>
            </div>

            <div>
                <h2 class="site-footer__heading">Website</h2>
                <ul class="site-footer__list">
                    @foreach ($footerLinks as $link)
                        <li>
                            @if (\Illuminate\Support\Facades\Route::has($link['route']))
                                <a href="{{ route($link['route']) }}" class="site-footer__link" data-curtain data-curtain-label="{{ $link['label'] }}">{{ $link['label'] }}</a>
                            @else
                                <span class="site-footer__link">{{ $link['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="stack">
                <h2 class="site-footer__heading">Contact</h2>
                <ul class="site-footer__list">
                    <li>
                        <a href="{{ $contact['phone_href'] }}" class="site-footer__link tabular-nums">{{ $contact['phone_display'] }}</a>
                    </li>
                    <li>
                        <a href="{{ $contact['email_href'] }}" class="site-footer__link">{{ $contact['email'] }}</a>
                    </li>
                    <li>
                        <a
                            href="{{ $contact['whatsapp_href'] }}?text={{ rawurlencode('Hello Aarav Enterprises, I would like to enquire about your RO water purifiers or services.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="site-footer__link"
                        >
                            WhatsApp Enquiry
                        </a>
                    </li>
                </ul>
                <div class="contact-actions">
                    <x-contact-action channel="phone" label="Call Now" />
                    <x-contact-action
                        channel="whatsapp"
                        label="WhatsApp Us"
                        message="Hello Aarav Enterprises, I would like to enquire about your RO water purifiers or services."
                    />
                </div>
            </div>
        </div>

        <div class="site-footer__meta">
            <span>&copy; {{ date('Y') }} {{ $businessName }}. All rights reserved.</span>
            <span>{{ $category }} - {{ $address['city'] }}, {{ $address['state'] }}</span>
        </div>
    </div>
</footer>
