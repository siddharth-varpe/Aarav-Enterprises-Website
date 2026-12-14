<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSlugRedirect;
use App\Models\User;
use App\Services\MarkdownSanitizerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BlogSeeder extends Seeder
{
    public function __construct(
        private readonly MarkdownSanitizerService $markdownSanitizer,
    ) {}

    /**
     * Seed six educational RO water purifier articles with categories, SEO metadata,
     * and relatable featured photography stored on the public disk so every article
     * is directly editable and manageable through the Admin Dashboard.
     */
    public function run(): void
    {
        $adminId = User::query()->where('is_admin', true)->value('id')
            ?? User::query()->value('id');

        $categoriesData = [
            [
                'name' => 'RO Maintenance & Care',
                'slug' => 'ro-maintenance-care',
                'description' => 'Practical guides covering routine RO water purifier inspection, pre-filter hygiene, and timely servicing.',
            ],
            [
                'name' => 'Purifier Buying Guides',
                'slug' => 'purifier-buying-guides',
                'description' => 'Helpful background on RO purifier formats, filtration stages, and kitchen placement considerations before purchasing.',
            ],
            [
                'name' => 'Troubleshooting & Repair',
                'slug' => 'troubleshooting-repair',
                'description' => 'Clear symptom checklists and troubleshooting basics to help homeowners describe RO purifier issues accurately.',
            ],
        ];

        $categoryIds = [];
        foreach ($categoriesData as $catData) {
            $category = BlogCategory::query()->firstOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                ]
            );
            $categoryIds[$catData['slug']] = $category->id;
        }

        $articles = $this->articleDefinitions();

        foreach ($articles as $article) {
            $slug = $article['slug'];

            $alreadyExists = Blog::query()->where('slug', $slug)->exists()
                || BlogSlugRedirect::query()->where('old_slug', $slug)->exists();

            if ($alreadyExists) {
                continue;
            }

            $featuredImagePath = $this->publishFeaturedImage(
                $article['source_image'],
                $article['storage_filename']
            );

            Blog::query()->create([
                'title' => $article['title'],
                'slug' => $slug,
                'excerpt' => $article['excerpt'],
                'body' => $article['body'],
                'body_html' => $this->markdownSanitizer->toSafeHtml($article['body']),
                'featured_image_path' => $featuredImagePath,
                'featured_image_alt' => $article['image_alt'],
                'category_id' => $categoryIds[$article['category_slug']] ?? null,
                'author_id' => $adminId,
                'author_name' => config('business.name', 'Aarav Enterprises'),
                'status' => Blog::STATUS_PUBLISHED,
                'is_featured' => $article['is_featured'],
                'published_at' => now()->subDays($article['days_ago']),
                'seo_title' => $article['seo_title'],
                'meta_description' => $article['meta_description'],
                'focus_keyword' => $article['focus_keyword'],
                'supporting_keywords' => $article['supporting_keywords'],
                'is_indexable' => true,
            ]);
        }
    }

    private function publishFeaturedImage(string $sourceFilename, string $targetFilename): ?string
    {
        $sourcePath = resource_path('media/blogs/' . $sourceFilename);
        if (! is_file($sourcePath)) {
            return null;
        }

        $storagePath = 'blog/featured/' . $targetFilename;
        if (! Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->put($storagePath, (string) file_get_contents($sourcePath));
        }

        return $storagePath;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function articleDefinitions(): array
    {
        return [
            [
                'title' => 'Signs Your RO Water Purifier Needs Servicing or Filter Inspection',
                'slug' => 'signs-ro-water-purifier-needs-servicing',
                'category_slug' => 'ro-maintenance-care',
                'is_featured' => true,
                'days_ago' => 12,
                'source_image' => 'ro-purifier-servicing-inspection.webp',
                'storage_filename' => 'ro-purifier-servicing-inspection.webp',
                'image_alt' => 'Technician inspecting internal tubing and filter cartridges inside an open domestic wall-mounted RO water purifier',
                'excerpt' => 'Notice slower water dispensing, taste changes, or unusual noise from your purifier? Recognising early warning signs helps keep household drinking water consistent.',
                'seo_title' => 'Signs Your RO Water Purifier Needs Servicing | Aarav Enterprises',
                'meta_description' => 'Notice slow water flow, taste changes, or unusual pump noise? Learn common signs your RO water purifier may need servicing or inspection.',
                'focus_keyword' => 'signs RO water purifier needs servicing',
                'supporting_keywords' => [
                    'RO purifier servicing tips',
                    'slow RO water flow',
                    'RO filter inspection',
                ],
                'body' => <<<'MD'
A domestic RO water purifier runs quietly in the background every day, so small performance changes are easy to miss until dispensing slows down or stops altogether. Paying attention to early warning signs makes it straightforward to plan an inspection before daily drinking water availability is disrupted.

## Common Indicators to Watch For

- **Noticeably slower water flow:** If the storage tank takes much longer than usual to refill or tap pressure drops sharply, external sediment cartridges or internal filters may be accumulating suspended particles from the feed water line.
- **Unfamiliar taste or odour:** Clean RO water should taste neutral and fresh. A sudden change in taste or smell after months of regular household use generally points toward carbon or post-filtration media reaching capacity.
- **Continuous drain line discharge:** When water continues flowing out of the reject tube even after the tank appears full, a valve or float mechanism inside the unit may need inspection.
- **Unusual vibration or pump noise:** Persistent humming, rattling, or frequent on-off cycling while water pressure is normal warrants an internal check of fittings and pump pressure.
- **Dampness around connectors or pre-filter bowls:** Any dripping underneath the external sediment housing or inside the cabinet door should be checked promptly to protect kitchen surfaces.

## Why Routine Checks Matter

Local municipal or borewell feed water conditions fluctuate across seasons, changing how quickly sediment and dissolved solids load the filters. Checking the unit on a sensible schedule helps maintain balanced flow and cleaner kitchen hygiene around the purifier outlet.

## Next Steps for Servicing in Rahatani, Pune

If you have noticed any of these changes in your home or workplace purifier, you can visit our [RO Services page](/services) or contact **Aarav Enterprises** directly on `+91 97306 02146` to describe the symptoms and discuss servicing arrangements.
MD,
            ],
            [
                'title' => 'How to Choose the Right RO Water Purifier for Your Kitchen Space',
                'slug' => 'how-to-choose-ro-water-purifier-for-kitchen',
                'category_slug' => 'purifier-buying-guides',
                'is_featured' => false,
                'days_ago' => 10,
                'source_image' => 'ro-kitchen-purifier-placement.webp',
                'storage_filename' => 'ro-kitchen-purifier-placement.webp',
                'image_alt' => 'Clean white wall-mounted domestic RO water purifier mounted above a kitchen sink with glass water pitcher nearby',
                'excerpt' => 'Planning to buy a domestic RO water purifier? Check kitchen placement, plumbing access, and daily household usage habits before choosing a unit.',
                'seo_title' => 'How to Choose an RO Water Purifier for Your Home | Aarav Enterprises',
                'meta_description' => 'Planning to buy an RO water purifier? Learn what kitchen space, plumbing, and daily usage details to check before choosing a purifier.',
                'focus_keyword' => 'how to choose RO water purifier',
                'supporting_keywords' => [
                    'domestic RO water purifier buying guide',
                    'kitchen water purifier selection',
                    'home RO purifier placement check',
                ],
                'body' => <<<'MD'
Buying a water purifier involves more than looking at exterior styling. A unit that fits smoothly into your kitchen layout, matches your water supply connections, and supports your family's daily drinking habits will always feel easier to live with.

## 1. Check Available Wall, Counter, or Under-Sink Space

Start by measuring the exact spot near your kitchen sink:

- **Wall height and cabinet clearance:** Ensure there is comfortable space above the sink or counter so the unit hangs clear of wall cabinets and leaves room for dispensing bottles or jugs.
- **Power socket proximity:** Domestic RO units require a nearby three-pin electrical outlet positioned safely away from direct water splashes.
- **Inlet and drain routing:** Verify where the cold water supply angle valve sits and where the reject drain tubing can run neatly into the sink trap or drain line.

## 2. Consider Daily Household Drinking Requirements

Think about how many people rely on the purifier each day and whether drinking water is filled directly into glasses, kitchen vessels, or storage bottles. Larger families or shared workspaces often prefer integrated storage cabinets, while compact kitchens may benefit from slim wall-mounted or under-sink configurations.

## 3. Keep Future Filter Access in Mind

Good placement also makes future maintenance cleaner. Avoid squeezing a purifier into a tight corner where opening the front casing or inspecting the external pre-filter housing becomes awkward later on.

## Exploring Available RO Options

Browse current configurations on our [RO Products page](/products) or reach out to **Aarav Enterprises** in Rahatani, Pune via WhatsApp or telephone to discuss which format suits your kitchen layout best.
MD,
            ],
            [
                'title' => 'Understanding Sediment, Carbon and RO Membrane Stages in Simple Terms',
                'slug' => 'understanding-ro-filtration-stages-sediment-carbon-membrane',
                'category_slug' => 'purifier-buying-guides',
                'is_featured' => false,
                'days_ago' => 8,
                'source_image' => 'ro-filtration-cartridges-membrane.webp',
                'storage_filename' => 'ro-filtration-cartridges-membrane.webp',
                'image_alt' => 'Domestic RO membrane element, sediment cartridge, carbon block cartridge, translucent filter housing, and white tubing arranged cleanly',
                'excerpt' => 'Curious what happens inside a reverse osmosis water purifier? Here is a clear overview of how sediment filters, activated carbon, and the RO membrane work together.',
                'seo_title' => 'Sediment, Carbon & RO Membrane Stages Explained | Aarav Enterprises',
                'meta_description' => 'Learn in plain language how sediment cartridges, activated carbon blocks, and the RO membrane work inside a domestic RO water purifier.',
                'focus_keyword' => 'RO water purifier filtration stages',
                'supporting_keywords' => [
                    'sediment and carbon filter role',
                    'RO membrane explained',
                    'domestic RO purification process',
                ],
                'body' => <<<'MD'
Inside almost every domestic RO water purifier sits a coordinated sequence of filtration cartridges. Understanding what each primary component handles makes both buying comparisons and maintenance conversations far clearer.

## Stage One: Sediment Pre-Filtration

Incoming tap water usually passes first through a spun polypropylene **sediment filter**. Its job is mechanical screening - trapping visible grit, silt, rust flakes, and fine suspended sand before water reaches finer internal components. Keeping sediment out early helps protect downstream cartridges and pumps.

## Stage Two: Activated Carbon Conditioning

Next, **activated carbon** cartridges address organic compounds, chlorine taste, and odour that commonly affect municipal water supplies. Carbon pre-treatment also helps condition incoming water before it reaches the delicate reverse osmosis layer.

## Stage Three: The Reverse Osmosis Membrane

At the core of the purifier sits the **RO membrane**, a semi-permeable spiral element engineered to separate dissolved salts and fine impurities under boosted pump pressure. Purified water moves onward toward the clean storage reservoir, while concentrated dissolved minerals are routed safely out through the reject line.

## Post-Filtration & Clean Storage

After the RO membrane, clean water typically passes through a polishing filter stage before resting inside the covered food-grade tank ready for everyday kitchen use.

If you would like to understand purifier configurations available through **Aarav Enterprises**, explore our [RO Products catalogue](/products) or learn about routine inspection options on our [RO Services page](/services).
MD,
            ],
            [
                'title' => 'Wall-Mounted, Under-Sink or Countertop: Comparing Domestic RO Formats',
                'slug' => 'wall-mounted-vs-under-sink-vs-countertop-ro-purifier',
                'category_slug' => 'purifier-buying-guides',
                'is_featured' => false,
                'days_ago' => 6,
                'source_image' => 'undersink-ro-kitchen-cabinet.webp',
                'storage_filename' => 'undersink-ro-kitchen-cabinet.webp',
                'image_alt' => 'Organized kitchen under-sink cabinet housing vertical RO filter cartridges, cylindrical storage vessel, and color-coded water tubing',
                'excerpt' => 'Compare how wall-mounted, under-sink, and countertop RO water purifiers fit into different kitchen designs before making an enquiry.',
                'seo_title' => 'Wall-Mounted vs Under-Sink vs Countertop RO Purifiers | Aarav Enterprises',
                'meta_description' => 'Compare wall-mounted, under-sink, and countertop RO water purifiers across space requirements, tap access, and kitchen aesthetics.',
                'focus_keyword' => 'wall mounted vs under sink RO purifier',
                'supporting_keywords' => [
                    'countertop RO water purifier',
                    'compact RO purifier formats',
                    'under sink RO system',
                ],
                'body' => <<<'MD'
Modern kitchens vary widely in cabinetry, countertop depth, and wall area near the sink. Choosing between wall-mounted, under-sink, and countertop RO purifier layouts starts with understanding the strengths of each format.

## Wall-Mounted RO Purifiers

Wall-mounted units remain the most familiar choice for Indian kitchens because they keep the countertop completely clear beneath the unit. Water dispenses directly from a front tap at standing height, while the enclosure covers both filtration components and storage cleanly.

- **Best suited for:** Kitchens with free tiled wall space above or beside the sink.
- **Consideration:** Requires drilling wall anchors cleanly into masonry or tile.

## Under-Sink RO Systems

Under-sink systems tuck the filter manifold and pressurized storage tank neatly inside the base cabinet beneath your sink, leaving only a dedicated slim drinking water faucet visible above the counter.

- **Best suited for:** Modular kitchens where clean upper walls or overhead storage cabinets leave little wall mounting space.
- **Consideration:** Needs dry cabinet depth below the sink basin and a power point inside the cabinet.

## Countertop RO Purifiers

Countertop units sit directly on a corner of the kitchen counter or pantry shelf without requiring wall drilling. They work smoothly where walls cannot be drilled or in rented apartments where minimal permanent fixture changes are preferred.

- **Best suited for:** Compact kitchens or setups requiring movable placement near a tap connection.

Compare illustrative format categories on our [RO Products page](/products) and contact **Aarav Enterprises** to confirm which units are currently available.
MD,
            ],
            [
                'title' => 'Common RO Water Purifier Issues and What to Note Before Calling for Repair',
                'slug' => 'common-ro-water-purifier-issues-repair-checklist',
                'category_slug' => 'troubleshooting-repair',
                'is_featured' => false,
                'days_ago' => 4,
                'source_image' => 'ro-purifier-troubleshooting-check.webp',
                'storage_filename' => 'ro-purifier-troubleshooting-check.webp',
                'image_alt' => 'Technician kneeling beside an under-sink kitchen cabinet checking the brass inlet valve and white RO feed-water fitting',
                'excerpt' => 'Experiencing no water output, persistent leakage, or power trouble? Note these quick details so your repair enquiry is clear from the very first call.',
                'seo_title' => 'Common RO Purifier Issues & Repair Checklist | Aarav Enterprises',
                'meta_description' => 'Noting the right symptoms before requesting RO repair saves time. Check inlet supply, tank flow, leaks, and power indicators cleanly.',
                'focus_keyword' => 'common RO water purifier issues',
                'supporting_keywords' => [
                    'RO purifier not dispensing water',
                    'RO purifier troubleshooting',
                    'RO repair enquiry checklist',
                ],
                'body' => <<<'MD'
When an RO purifier stops filling or begins dripping unexpectedly, sharing clear observations during your enquiry makes troubleshooting much faster. Before opening up any cover yourself, review a few quick external checks and jot down what you notice.

## Quick Safety Checks Before Enquiring

1. **Confirm mains water and angle valve supply:** Make sure overhead tank pressure is normal and the inlet ball valve feeding the purifier tubing is open.
2. **Verify the wall power socket:** Check whether the switch is turned on and whether any indicator lamp on the front panel lights up.
3. **Spot the exact leak point (without disassembling):** Note whether dampness comes from the wall tap connection, the translucent blue external housing bowl, the bottom cabinet drip tray, or the dispensing tap.

## Helpful Details to Share With Aarav Enterprises

When calling `+91 97306 02146` or messaging us on WhatsApp, mentioning three points helps clarify your enquiry right away:

- **Purifier format and approximate age/brand** (if known).
- **Primary symptom:** No water dispensing, very slow tank fill, leakage while running, constant reject drain flow, or odd taste.
- **Your locality in Rahatani or nearby Pune areas**, along with convenient timings to connect.

You do not need technical terms to reach out - visit our [RO Services page](/services) or send a quick WhatsApp message describing what you observe, and we will guide you through the next step.
MD,
            ],
            [
                'title' => 'Everyday Hygiene and Pre-Filter Care Habits for Home RO Purifiers',
                'slug' => 'everyday-hygiene-and-pre-filter-care-for-ro-purifiers',
                'category_slug' => 'ro-maintenance-care',
                'is_featured' => false,
                'days_ago' => 2,
                'source_image' => 'ro-clean-drinking-water-tap.webp',
                'storage_filename' => 'ro-clean-drinking-water-tap.webp',
                'image_alt' => 'Crystal-clear drinking water pouring smoothly from a brushed-steel purifier faucet into a clean transparent glass tumbler',
                'excerpt' => 'Simple weekly habits keep the dispensing spout, outer cabinet, and surrounding kitchen area clean without interfering with internal purifier seals.',
                'seo_title' => 'Everyday Hygiene & Pre-Filter Care for RO Purifiers | Aarav Enterprises',
                'meta_description' => 'Learn practical everyday cleaning and pre-filter awareness habits to keep your domestic RO water purifier spout and cabinet hygienic.',
                'focus_keyword' => 'RO water purifier maintenance tips',
                'supporting_keywords' => [
                    'water purifier hygiene habits',
                    'external pre filter care',
                    'drinking water purifier upkeep',
                ],
                'body' => <<<'MD'
While internal filter replacements and pump checks are best left to trained servicing, everyday hygiene habits around the outside of your RO purifier play a real part in keeping household drinking water inviting.

## Keep the Dispensing Spout and Drip Area Clean

- Wipe the exterior cabinet and stainless or food-grade tap nozzle once a week using a clean, soft damp cloth - avoid harsh scouring powders or strong chemical sprays near the dispensing tip.
- Empty and rinse any detachable bottom drip tray so standing droplets do not collect dust.
- Rinse refillable drinking water bottles and glass carafes thoroughly with clean water before refilling at the tap.

## Watch the External Pre-Filter Bowl

Many wall-mounted setups use a transparent blue **pre-filter housing** mounted beside the main unit. Because its casing is translucent, you can occasionally glance at the exterior without opening anything: visible dark mud buildup inside the bowl or noticeable darkening on the outer spun layer is a helpful visual cue that servicing may be due soon.

## Keep Surrounding Kitchen Areas Dry

Avoid stacking damp cloths, dish soap containers, or hot utensils directly beneath the purifier power cord or housing joints. Clean airflow around the cabinet keeps plastic fittings neat and dry.

For questions about servicing schedules, inspection, or choosing a new unit in Rahatani, Pune, visit our [About Aarav Enterprises page](/about) or contact us via [RO Services](/services).
MD,
            ],
        ];
    }
}
