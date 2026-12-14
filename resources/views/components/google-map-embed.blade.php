@props([
    'embedUrl' => null,
    'profileUrl',
    'directionsUrl',
    'listingName' => 'Aarav water purifier sales and services',
])

@if ($embedUrl)
    <div class="gmap-frame">
        <iframe
            src="{{ $embedUrl }}"
            title="Interactive Google Map showing {{ $listingName }} in Rahatani, Pune"
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"
            allowfullscreen
            class="gmap-frame__iframe"
        ></iframe>
    </div>
@else
    <div class="gmap-fallback surface-dark">
        <div class="gmap-fallback__pin" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                <circle cx="12" cy="10" r="3" />
            </svg>
        </div>

        <div class="stack stack--sm" style="align-items: center;">
            <span class="eyebrow">Verified Google Maps Profile</span>
            <h3>{{ $listingName }}</h3>
            <p class="text-small">
                Rahatani, Pune, Maharashtra &bull; Coordinates: <span class="tabular-nums">{{ config('google.maps.coordinates.latitude') }}, {{ config('google.maps.coordinates.longitude') }}</span>
            </p>
            <p class="text-small" style="max-width: 44ch;">
                Interactive embedded map view activates automatically once the Google Maps Embed API key and verified Place ID are configured.
            </p>
        </div>

        <div class="contact-actions" style="justify-content: center;">
            <x-button-primary :href="$profileUrl" target="_blank" rel="noopener noreferrer">
                Open in Google Maps
            </x-button-primary>
            <x-button-secondary :href="$directionsUrl" :inverse="true" target="_blank" rel="noopener noreferrer">
                Get Directions
            </x-button-secondary>
        </div>
    </div>
@endif
