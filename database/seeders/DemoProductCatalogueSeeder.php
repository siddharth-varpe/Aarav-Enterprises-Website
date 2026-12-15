<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\MarkdownSanitizerService;
use Illuminate\Database\Seeder;

class DemoProductCatalogueSeeder extends Seeder
{
    public static bool $allowProductionSeed = false;

    public function run(): void
    {
        if (app()->isProduction() && ! self::$allowProductionSeed) {
            $this->command?->warn('Skipped DemoProductCatalogueSeeder in production environment.');

            return;
        }

        $categories = [
            'wall-mounted' => ProductCategory::query()->firstOrCreate(
                ['slug' => 'wall-mounted'],
                [
                    'name' => 'Wall-Mounted',
                    'description' => 'Domestic wall-mounted RO water purifiers for Indian kitchens.',
                    'is_active' => true,
                    'display_order' => 1,
                ]
            ),
            'under-sink' => ProductCategory::query()->firstOrCreate(
                ['slug' => 'under-sink'],
                [
                    'name' => 'Under-Sink',
                    'description' => 'Compact under-counter residential RO filtration systems.',
                    'is_active' => true,
                    'display_order' => 2,
                ]
            ),
            'countertop' => ProductCategory::query()->firstOrCreate(
                ['slug' => 'countertop'],
                [
                    'name' => 'Countertop',
                    'description' => 'Freestanding countertop RO purifier appliances for kitchen worktops.',
                    'is_active' => true,
                    'display_order' => 3,
                ]
            ),
        ];

        $assetMap = collect(Product::demoAssetCatalog())->keyBy('key');
        $sanitizer = app(MarkdownSanitizerService::class);

        $products = [
            [
                'name' => 'Wall-Mounted RO Purifier - Classic White',
                'slug' => 'wall-mounted-ro-purifier-classic-white',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-white',
                'short_description' => 'Classic matte white wall-mounted domestic RO water purifier for everyday home drinking water needs. Contact Aarav Enterprises for pricing and availability.',
                'full_description' => "A classic white wall-mounted domestic RO water purifier designed for reliable everyday drinking water purification in home kitchens.\n\nConnect with Aarav Enterprises by phone or WhatsApp (+91 97306 02146) to confirm current pricing, warranty details, and installation availability.",
                'is_featured' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'Wall-Mounted RO Purifier - Dark Glass',
                'slug' => 'wall-mounted-ro-purifier-dark-glass',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-dark-glass',
                'short_description' => 'Contemporary dark-glass fascia wall-mounted RO water purifier for modern kitchens. Enquire directly for pricing and availability.',
                'full_description' => "A two-tone dark glass front panel wall-mounted RO water purifier suited for modern domestic kitchens.\n\nConnect with Aarav Enterprises on WhatsApp or +91 97306 02146 for current pricing, warranty terms, and installation scheduling.",
                'is_featured' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Compact RO Water Purifier',
                'slug' => 'compact-ro-water-purifier',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-compact',
                'short_description' => 'Slim, space-saving vertical RO water purifier cabinet suited for compact kitchen wall installations.',
                'full_description' => "A slim vertical-profile domestic RO water purifier built for kitchens where wall width is limited.\n\nPlease contact Aarav Enterprises on WhatsApp or +91 97306 02146 to check current stock, pricing, and installation suitability.",
                'is_featured' => false,
                'display_order' => 3,
            ],
            [
                'name' => 'Premium RO Purifier - White & Silver',
                'slug' => 'premium-ro-purifier-white-silver',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-silver',
                'short_description' => 'White domestic RO water purifier with brushed-silver front detailing for modern home kitchens.',
                'full_description' => "A wall-mounted domestic RO water purifier combining a matte white cabinet with metallic brushed-silver front trim.\n\nContact Aarav Enterprises on WhatsApp or +91 97306 02146 for current pricing, warranty coverage, and installation details.",
                'is_featured' => false,
                'display_order' => 4,
            ],
            [
                'name' => 'Under-Sink RO Purification System',
                'slug' => 'under-sink-ro-purification-system',
                'category_slug' => 'under-sink',
                'asset_key' => 'ro-purifier-undersink',
                'short_description' => 'Compact under-counter RO filtration assembly with pressurized storage tank for modular kitchen cabinets.',
                'full_description' => "An under-sink RO filtration assembly designed for concealed installation beneath the kitchen counter alongside a pressurized storage tank.\n\nContact Aarav Enterprises on WhatsApp or +91 97306 02146 for cabinet sizing guidance, current pricing, and installation details.",
                'is_featured' => false,
                'display_order' => 5,
            ],
            [
                'name' => 'Countertop RO Water Purifier',
                'slug' => 'countertop-ro-water-purifier',
                'category_slug' => 'countertop',
                'asset_key' => 'ro-purifier-countertop',
                'short_description' => 'Freestanding tabletop RO water purifier in white and navy finish for kitchen worktops.',
                'full_description' => "A freestanding countertop RO water purifier designed to rest neatly on kitchen worktops without wall drilling.\n\nContact Aarav Enterprises on WhatsApp or +91 97306 02146 for current pricing, warranty information, and availability.",
                'is_featured' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($products as $item) {
            $existing = Product::query()->where('slug', $item['slug'])->first();

            // Never overwrite a genuine owner-updated product record with custom brand/price/photo.
            if ($existing && ! $existing->is_demo) {
                continue;
            }

            $asset = $assetMap->get($item['asset_key']);
            $category = $categories[$item['category_slug']];

            $payload = [
                'name' => $item['name'],
                'brand' => null,
                'model_number' => null,
                'category_id' => $category->id,
                'short_description' => $item['short_description'],
                'full_description' => $item['full_description'],
                'full_description_html' => $sanitizer->toSafeHtml($item['full_description']),
                'main_image_path' => $asset['image_path'],
                'main_thumb_path' => $asset['thumb_path'],
                'main_image_alt' => $asset['alt_text'],
                'price' => null,
                'offer_price' => null,
                'price_display_mode' => Product::PRICE_CONTACT,
                'availability_status' => Product::AVAIL_ENQUIRE,
                'status' => Product::STATUS_PUBLISHED,
                'is_featured' => $item['is_featured'],
                'is_demo' => false,
                'display_order' => $item['display_order'],
                'published_at' => $existing?->published_at ?? now(),
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Product::query()->create($payload + ['slug' => $item['slug']]);
            }
        }
    }
}
