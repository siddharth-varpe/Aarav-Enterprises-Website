<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Global Search Engine Indexing Control
    |--------------------------------------------------------------------------
    |
    | Must remain false in local/staging environments so unfinished or
    | non-production instances are never indexed accidentally. Enable only
    | after confirming the verified production domain and HTTPS configuration.
    |
    */

    'indexing_enabled' => (bool) env('SEO_INDEXING_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Canonical URL Policy
    |--------------------------------------------------------------------------
    */

    'enforce_canonical_redirects' => (bool) env('SEO_ENFORCE_CANONICAL_REDIRECTS', false),

    'trailing_slash' => (bool) env('SEO_TRAILING_SLASH', false),

    /*
    |--------------------------------------------------------------------------
    | Page-Level Default Metadata (Distinct Intent per Primary Page)
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'home' => [
            'title' => 'RO Water Purifier Sales & Service in Rahatani, Pune | Aarav Enterprises',
            'description' => 'Looking for an RO water purifier in Rahatani, Pune? Contact Aarav Enterprises for water purifier sales, repair and servicing enquiries.',
            'focus_keyword' => 'RO water purifier sales and service in Rahatani Pune',
            'supporting_keywords' => [
                'RO water purifier Rahatani',
                'water purifier sales Rahatani',
                'RO purifier service Rahatani',
                'RO water purifier Pune',
                'Aarav Enterprises Pune',
                'water purifier sales and service Pune',
            ],
            'search_intent' => 'local',
            'target_location' => 'Rahatani, Pune, Maharashtra',
            'breadcrumb_label' => 'Home',
        ],
        'about' => [
            'title' => 'About Aarav Enterprises | RO Purifier Business in Rahatani, Pune',
            'description' => 'Get to know Aarav Enterprises, a Rahatani, Pune business focused on RO water purifier sales and service enquiries. Contact us directly.',
            'focus_keyword' => 'Aarav Enterprises Rahatani Pune',
            'supporting_keywords' => [
                'Aarav Enterprises water purifier services',
                'RO water purifier business Rahatani',
                'water purifier sales and service business Pune',
            ],
            'search_intent' => 'navigational',
            'target_location' => 'Rahatani, Pune, Maharashtra',
            'breadcrumb_label' => 'About Us',
        ],
        'products' => [
            'title' => 'RO Water Purifiers for Sale in Rahatani, Pune | Aarav Enterprises',
            'description' => 'Explore RO water purifier options from Aarav Enterprises in Rahatani, Pune. Contact us to enquire about available products, details and pricing.',
            'focus_keyword' => 'RO water purifier sales in Rahatani Pune',
            'supporting_keywords' => [
                'buy RO water purifier Pune',
                'RO water purifier products',
                'water purifier sales Pune',
                'domestic RO water purifier',
                'RO purifier price enquiry Pune',
            ],
            'search_intent' => 'commercial',
            'target_location' => 'Rahatani, Pune, Maharashtra',
            'breadcrumb_label' => 'RO Products',
        ],
        'services' => [
            'title' => 'RO Water Purifier Repair & Service in Rahatani, Pune | Aarav Enterprises',
            'description' => 'Need RO water purifier repair or servicing in Rahatani, Pune? Contact Aarav Enterprises to discuss your purifier issue and service requirements.',
            'focus_keyword' => 'RO water purifier repair in Rahatani Pune',
            'supporting_keywords' => [
                'RO purifier service Rahatani',
                'water purifier repair Pune',
                'RO servicing Rahatani',
                'RO water purifier maintenance Pune',
                'RO purifier repair service Pune',
            ],
            'search_intent' => 'transactional',
            'target_location' => 'Rahatani, Pune, Maharashtra',
            'breadcrumb_label' => 'RO Services',
        ],
        'blog' => [
            'title' => 'RO Water Purifier Tips & Guides | Aarav Enterprises',
            'description' => 'Explore useful guides on RO water purifier maintenance, common issues, product selection and water purification from Aarav Enterprises.',
            'focus_keyword' => 'RO water purifier maintenance tips and guides',
            'supporting_keywords' => [
                'RO water purifier maintenance',
                'water purifier maintenance tips',
                'RO purifier troubleshooting',
                'RO purifier buying guide',
                'water purification information',
            ],
            'search_intent' => 'informational',
            'target_location' => null,
            'breadcrumb_label' => 'Blog',
        ],
    ],

];
