@props([
    'showPhotoSlot' => false,
    'businessPhoto' => null,
    'businessPhotoAlt' => 'Aarav Enterprises in Rahatani, Pune',
])

@php
    $businessName = config('business.name');
    $address = config('business.address');
    $contact = config('business.contact');
    $directionsUrl = app(\App\Services\GooglePlaceReviewsService::class)->directionsUrl();
    $profileUrl = app(\App\Services\GooglePlaceReviewsService::class)->profileUrl();
@endphp

<div class="location-panel {{ $showPhotoSlot ? 'location-panel--split' : 'location-panel--balanced' }}">
    <div class="location-panel__identity stack stack--sm">
        <span class="eyebrow">Business Address</span>
        <h3>{{ $businessName }}</h3>
        <p class="text-small">
            {{ config('business.category') }}
        </p>

        <address class="location-panel__address">
            {{ $address['line_1'] }},<br>
            {{ $address['line_2'] }},<br>
            {{ $address['city'] }}, {{ $address['state'] }} {{ $address['postal_code'] }}, {{ $address['country'] }}
        </address>
    </div>

    <div class="location-panel__contact stack">
        <dl class="meta-list">
            <div class="meta-list__row">
                <dt>Telephone</dt>
                <dd><a href="{{ $contact['phone_href'] }}" class="tabular-nums">{{ $contact['phone_display'] }}</a></dd>
            </div>
            <div class="meta-list__row">
                <dt>Email</dt>
                <dd><a href="{{ $contact['email_href'] }}">{{ $contact['email'] }}</a></dd>
            </div>
        </dl>

        <div class="cluster location-panel__actions">
            <x-button-primary :href="$directionsUrl" target="_blank" rel="noopener noreferrer">
                Get Directions
            </x-button-primary>
            <x-contact-action
                channel="phone"
                label="Call Business"
                aria-label="Call Aarav Enterprises now"
                title="Call Business"
            />
        </div>
    </div>

    @if ($showPhotoSlot)
        <div class="location-panel__media">
            @if ($businessPhoto)
                <img
                    src="{{ asset($businessPhoto) }}"
                    alt="{{ $businessPhotoAlt }}"
                    width="640"
                    height="440"
                    loading="lazy"
                    decoding="async"
                    class="media-frame__img"
                >
            @else
                <div class="media-placeholder" aria-label="Space reserved for Aarav Enterprises business photograph">
                    <svg class="media-placeholder__graphic" viewBox="0 0 320 200" fill="none" aria-hidden="true">
                        <rect x="1" y="1" width="318" height="198" rx="4" stroke="#94B3C7" stroke-width="1.5" stroke-dasharray="6 6" />
                        <circle cx="160" cy="84" r="34" stroke="#0D75AE" stroke-width="1.5" />
                        <path d="M160 62C160 62 142 82 142 93A18 18 0 0 0 178 93C178 82 160 62 160 62Z" stroke="#0B2942" stroke-width="1.75" fill="#EAF3F8" />
                        <line x1="88" y1="142" x2="232" y2="142" stroke="#CFE0EB" stroke-width="2" />
                        <line x1="116" y1="156" x2="204" y2="156" stroke="#CFE0EB" stroke-width="2" />
                    </svg>
                    <p class="text-small">
                        Reserved for verified Aarav Enterprises business photograph from Rahatani, Pune.
                    </p>
                </div>
            @endif
        </div>
    @endif
</div>
