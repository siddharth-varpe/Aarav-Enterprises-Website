<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Maps Business Profile & Interactive Map Embed
    |--------------------------------------------------------------------------
    |
    | The Place ID must be confirmed through the official Places API
    | (`php artisan google:verify-place`) before enabling API calls or embeds.
    | Never substitute legacy /g/ identifiers or unverified IDs.
    |
    */

    'maps' => [
        'listing_name' => 'Aarav water purifier sales and services',
        'marathi_listing_name' => 'आरव वॉटर प्यूरीफायर सेल्स एंड सर्विसेज',
        'profile_url' => env(
            'GOOGLE_MAPS_PROFILE_URL',
            'https://www.google.com/maps/place/Aarav+water+purifier+sales+and+services/@18.6727626,73.5452986,107920m/data=!3m1!1e3!4m12!1m2!2m1!1saarav+water+purifier!3m8!1s0x3bc2b994a56cd645:0xa03378e3bea36435!8m2!3d18.608072!4d73.7871603!9m1!1b1!15sChRhYXJhdiB3YXRlciBwdXJpZmllcloWIhRhYXJhdiB3YXRlciBwdXJpZmllcpIBFXdhdGVyX2ZpbHRlcl9zdXBwbGllcuABAA!16s%2Fg%2F11zh5s1f0c?entry=ttu&g_ep=EgoyMDI2MTIwOS4wIKXMDSoASAFQAw%3D%3D'
        ),
        'place_id' => env('GOOGLE_MAPS_PLACE_ID') ?: null,
        'embed_api_key' => env('GOOGLE_MAPS_EMBED_API_KEY') ?: null,
        'embed_url' => env('GOOGLE_MAPS_EMBED_URL') ?: null,
        'coordinates' => [
            'latitude' => 18.608072,
            'longitude' => 73.7871603,
        ],
        'directions_base_url' => 'https://www.google.com/maps/dir/?api=1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Places API (New) — Server-Side Live Customer Reviews
    |--------------------------------------------------------------------------
    |
    | Requesting `reviews` uses Google Places API (New) Enterprise + Atmosphere
    | SKU. Keep GOOGLE_PLACES_REVIEWS_ENABLED=false until billing & key
    | restrictions are verified in Google Cloud Console.
    |
    */

    'places' => [
        'api_key' => env('GOOGLE_PLACES_API_KEY') ?: null,
        'reviews_enabled' => (bool) env('GOOGLE_PLACES_REVIEWS_ENABLED', false),
        'endpoint_base' => 'https://places.googleapis.com/v1/places',
        'timeout_seconds' => 4,
        'max_reviews' => 5,
    ],

];
