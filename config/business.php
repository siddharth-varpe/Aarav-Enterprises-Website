<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Verified Business Identity — Aarav Enterprises
    |--------------------------------------------------------------------------
    |
    | Only owner-supplied and verified facts belong here. Missing business
    | details must remain null until explicitly confirmed by the owner.
    |
    */

    'name' => env('BUSINESS_NAME', 'Aarav Enterprises'),

    'category' => 'RO Water Purifier Sales and Services',

    'maps_listing_name' => 'Aarav water purifier sales and services',

    'marathi_listing_name' => 'आरव वॉटर प्यूरीफायर सेल्स एंड सर्विसेज',

    'contact' => [
        'phone_display' => '+91 97306 02146',
        'phone_href' => 'tel:+919730602146',
        'whatsapp_href' => 'https://wa.me/919730602146',
        'email' => 'aaraventerprises02015@gmail.com',
        'email_href' => 'mailto:aaraventerprises02015@gmail.com',
    ],

    'address' => [
        'line_1' => 'Dwarka Sai, Shatantai Apartment',
        'line_2' => 'Sai Sagar Colony, Rahatani',
        'city' => 'Pune',
        'state' => 'Maharashtra',
        'postal_code' => '411017',
        'country' => 'India',
        'country_code' => 'IN',
        'full' => 'Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune, Maharashtra 411017, India',
    ],

    /*
    |--------------------------------------------------------------------------
    | Brand Assets (Official Owner-Supplied Logo & Derived Favicons)
    |--------------------------------------------------------------------------
    */

    'assets' => [
        'logo_light' => 'assets/brand/aarav-enterprises-logo.png',
        'logo_compact' => 'assets/brand/aarav-enterprises-logo-compact.png',
        'logo_dark' => 'assets/brand/aarav-enterprises-logo.png',
        'favicon_version' => '20261211',
        'default_og_image' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Operating Model & Structured Data Verification
    |--------------------------------------------------------------------------
    |
    | operating_model: 'unverified' | 'storefront' | 'service_area' | 'hybrid'
    | Only emit LocalBusiness with PostalAddress in JSON-LD when the owner
    | confirms that the Rahatani address is an approved customer-facing site.
    |
    */

    'schema' => [
        'operating_model' => env('BUSINESS_OPERATING_MODEL', 'unverified'),
        'local_business_verified' => (bool) env('BUSINESS_LOCAL_SCHEMA_VERIFIED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sample / Demo Product Catalogue Toggle
    |--------------------------------------------------------------------------
    |
    | Must remain false by default in production so illustrative sample entries
    | are hidden unless explicitly enabled by the business owner.
    |
    */

    'product_demo_mode' => filter_var(env('PRODUCT_DEMO_MODE', false), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Pending Business Details (Do Not Fabricate)
    |--------------------------------------------------------------------------
    |
    | Values remain null until confirmed by the business owner.
    |
    */

    'pending' => [
        'establishment_year' => null,
        'years_of_experience' => null,
        'technician_count' => null,
        'opening_hours' => null,
        'coordinates' => [
            'latitude' => null,
            'longitude' => null,
        ],
        'nearby_service_areas' => [],
        'product_brands_and_models' => [],
        'service_pricing_and_amc' => [],
        'warranties_and_guarantees' => [],
        'certifications' => [],
        'google_business_profile_url' => null,
        'owner_background' => null,
        'product_selection_guidance' => null,
        'testimonials' => [
            [
                'author_name' => 'Siddharth Varpe',
                'review_meta' => '1 review',
                'relative_time' => '3 months ago',
                'text' => 'Excellent RO filter repair service! Quick response, professional work, and reasonable charges. Highly recommended for reliable water purifier repairs.',
                'owner_response' => 'Thank u',
                'owner_response_time' => '3 months ago',
            ],
            [
                'author_name' => 'Komal Naikwadi',
                'review_meta' => '2 reviews',
                'relative_time' => '3 months ago',
                'text' => 'Best RO service.good work . Reasonable rate.',
                'owner_response' => 'Thank u',
                'owner_response_time' => '3 months ago',
            ],
            [
                'author_name' => 'Prajakta Sinare',
                'review_meta' => '2 reviews',
                'relative_time' => '3 months ago',
                'text' => 'Very happy with the water purifier. The water tastes fresh and clean, and the purifier works smoothly. The installation was also quick and professional.',
                'owner_response' => 'Thanks',
                'owner_response_time' => '3 months ago',
            ],
            [
                'author_name' => 'Vaibhav Sinare',
                'review_meta' => '1 review',
                'relative_time' => '2 months ago',
                'text' => 'They are doing good quality work I like the work',
                'owner_response' => 'Thanks',
                'owner_response_time' => '2 months ago',
            ],
            [
                'author_name' => 'Ashwini sahane',
                'review_meta' => '2 reviews',
                'relative_time' => '2 months ago',
                'text' => 'Filter quality and service are always best',
                'owner_response' => null,
                'owner_response_time' => null,
            ],
            [
                'author_name' => 'Suvarna Wale',
                'review_meta' => '1 review',
                'relative_time' => '2 months ago',
                'text' => 'Fast service and Quality work...',
                'owner_response' => 'Thanks',
                'owner_response_time' => '2 months ago',
            ],
            [
                'author_name' => 'Kartik Pawase',
                'review_meta' => '6 reviews',
                'relative_time' => '2 months ago',
                'text' => 'Excellent service provider',
                'owner_response' => 'Thank u',
                'owner_response_time' => '2 months ago',
            ],
            [
                'author_name' => 'Nikita Bomble',
                'review_meta' => '2 reviews',
                'relative_time' => '20 hours ago',
                'text' => 'Good service',
                'owner_response' => null,
                'owner_response_time' => null,
            ],
        ],
    ],

];
