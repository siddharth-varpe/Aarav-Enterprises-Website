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
                    'description' => 'Illustrative category for domestic wall-mounted RO water purifier styles.',
                    'is_active' => true,
                    'display_order' => 1,
                ]
            ),
            'under-sink' => ProductCategory::query()->firstOrCreate(
                ['slug' => 'under-sink'],
                [
                    'name' => 'Under-Sink',
                    'description' => 'Illustrative category for under-counter residential RO filtration systems.',
                    'is_active' => true,
                    'display_order' => 2,
                ]
            ),
            'countertop' => ProductCategory::query()->firstOrCreate(
                ['slug' => 'countertop'],
                [
                    'name' => 'Countertop',
                    'description' => 'Illustrative category for freestanding countertop RO purifier appliances.',
                    'is_active' => true,
                    'display_order' => 3,
                ]
            ),
        ];

        $assetMap = collect(Product::demoAssetCatalog())->keyBy('key');
        $sanitizer = app(MarkdownSanitizerService::class);

        $samples = [
            [
                'name' => 'Wall-Mounted RO Purifier - Classic White',
                'slug' => 'wall-mounted-ro-purifier-classic-white',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-white',
                'short_description' => 'Illustrative sample showing a classic matte white wall-mounted RO cabinet design. Contact Aarav Enterprises for currently available models.',
                'full_description' => "This sample catalogue entry illustrates a classic white wall-mounted domestic RO purifier format.\n\nNo brand, model number, capacity, or technical specification is assumed here. Connect with Aarav Enterprises by phone or WhatsApp to confirm currently stocked wall-mounted RO purifiers and pricing.",
                'is_featured' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'Wall-Mounted RO Purifier - Dark Glass',
                'slug' => 'wall-mounted-ro-purifier-dark-glass',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-dark-glass',
                'short_description' => 'Illustrative sample showing a contemporary dark-glass fascia wall-mounted RO style. Enquire directly for confirmed options.',
                'full_description' => "This sample catalogue entry illustrates a two-tone dark glass front panel wall-mounted RO purifier style for modern kitchens.\n\nActual manufacturer models, electrical ratings, storage capacity, and pricing must be confirmed directly with Aarav Enterprises.",
                'is_featured' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Compact RO Water Purifier',
                'slug' => 'compact-ro-water-purifier',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-compact',
                'short_description' => 'Illustrative sample depicting a slim, space-saving vertical RO purifier cabinet for compact wall installations.',
                'full_description' => "This sample catalogue entry represents a slim vertical-profile domestic RO purifier style suitable where kitchen wall width is limited.\n\nPlease contact Aarav Enterprises on WhatsApp or +91 97306 02146 to check confirmed compact RO units and installation suitability.",
                'is_featured' => false,
                'display_order' => 3,
            ],
            [
                'name' => 'Premium RO Purifier - White & Silver',
                'slug' => 'premium-ro-purifier-white-silver',
                'category_slug' => 'wall-mounted',
                'asset_key' => 'ro-purifier-silver',
                'short_description' => 'Illustrative sample showcasing a white domestic RO purifier finish with brushed-silver front detailing.',
                'full_description' => "This sample catalogue entry illustrates a wall-mounted purifier finish combining a matte white cabinet with metallic brushed-silver front trim.\n\nActual specifications, warranty terms, and model availability vary by current inventory and are shared directly on enquiry.",
                'is_featured' => false,
                'display_order' => 4,
            ],
            [
                'name' => 'Under-Sink RO Purification System',
                'slug' => 'under-sink-ro-purification-system',
                'category_slug' => 'under-sink',
                'asset_key' => 'ro-purifier-undersink',
                'short_description' => 'Illustrative sample presenting an under-counter RO filtration and pressure-tank assembly layout.',
                'full_description' => "This sample catalogue entry illustrates a compact under-sink RO filtration assembly arranged for concealed cabinet installation alongside a storage tank.\n\nTechnical specifications, plumbing prerequisites, and current model options are confirmed directly by Aarav Enterprises upon enquiry.",
                'is_featured' => false,
                'display_order' => 5,
            ],
            [
                'name' => 'Countertop RO Water Purifier',
                'slug' => 'countertop-ro-water-purifier',
                'category_slug' => 'countertop',
                'asset_key' => 'ro-purifier-countertop',
                'short_description' => 'Illustrative sample showing a freestanding tabletop RO water purifier appliance in white and navy finish.',
                'full_description' => "This sample catalogue entry illustrates a freestanding countertop RO purifier form factor designed to rest neatly on kitchen worktops.\n\nActual brands, dimensions, pricing, and availability must be verified directly with Aarav Enterprises before ordering.",
                'is_featured' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($samples as $item) {
            $existing = Product::query()->where('slug', $item['slug'])->first();

            // Never overwrite a genuine owner-converted product record.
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
                'is_demo' => true,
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
