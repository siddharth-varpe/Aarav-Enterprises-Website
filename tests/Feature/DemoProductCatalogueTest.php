<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Database\Seeders\DemoProductCatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoProductCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);

        config([
            'seo.indexing_enabled' => true,
            'app.url' => 'https://aarav-enterprises.test',
            'business.product_demo_mode' => true,
        ]);
    }

    private function fakePngUpload(string $filename = 'real-purifier.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAYAAABytg0kAAAAFElEQVR42mNkYGBgYGRkZGBgYAAAAQAAAgHjZ8kAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBytes ?: '');
    }

    public function test_all_six_banana_demo_product_webp_assets_and_thumbnails_exist(): void
    {
        $assets = Product::demoAssetCatalog();
        $this->assertCount(6, $assets);

        foreach ($assets as $asset) {
            $this->assertFileExists(public_path($asset['image_path']));
            $this->assertFileExists(public_path($asset['thumb_path']));
        }
    }

    public function test_demo_seeder_is_idempotent_creates_six_sample_records_and_blocks_production_by_default(): void
    {
        $this->seed(DemoProductCatalogueSeeder::class);
        $this->seed(DemoProductCatalogueSeeder::class);

        $this->assertSame(0, Product::query()->demo()->count());
        $this->assertSame(6, Product::query()->count());

        $expectedSlugs = [
            'wall-mounted-ro-purifier-classic-white',
            'wall-mounted-ro-purifier-dark-glass',
            'compact-ro-water-purifier',
            'premium-ro-purifier-white-silver',
            'under-sink-ro-purification-system',
            'countertop-ro-water-purifier',
        ];

        foreach ($expectedSlugs as $slug) {
            $item = Product::query()->where('slug', $slug)->firstOrFail();
            $this->assertFalse($item->is_demo);
            $this->assertStringNotContainsStringIgnoringCase('sample', $item->short_description . ' ' . $item->full_description);
            $this->assertStringNotContainsStringIgnoringCase('illustrative', $item->short_description . ' ' . $item->full_description);
            $this->assertNull($item->brand);
            $this->assertNull($item->model_number);
            $this->assertNull($item->price);
            $this->assertSame(Product::PRICE_CONTACT, $item->price_display_mode);
            $this->assertSame(Product::AVAIL_ENQUIRE, $item->availability_status);
            $this->assertSame(Product::STATUS_PUBLISHED, $item->status);
            $this->assertCount(0, $item->specifications);
        }

        // Production environment safeguard
        $this->app->detectEnvironment(fn () => 'production');
        $exitCode = Artisan::call('products:seed-demo');
        $this->assertSame(1, $exitCode);
        $this->app->detectEnvironment(fn () => 'testing');
    }

    public function test_public_catalogue_renders_demo_products_with_category_filters_disclaimer_and_sample_whatsapp_copy(): void
    {
        $this->seed(DemoProductCatalogueSeeder::class);

        $html = $this->get('/products')->assertStatus(200)->getContent();

        $this->assertStringContainsString('RO Water Purifiers', $html);
        $this->assertStringContainsString('catalogue-header', $html);
        $this->assertStringNotContainsString('catalogue-shopbar', $html);
        $this->assertStringContainsString('catalogue-category-filter', $html);
        // Price sort options are omitted cleanly when demo entries use "Contact for Price"
        $this->assertStringNotContainsString('price_asc', $html);
        $this->assertStringNotContainsString('price_desc', $html);
        $this->assertStringContainsString('Wall-Mounted RO Purifier - Classic White', $html);
        $this->assertStringContainsString('Countertop RO Water Purifier', $html);
        $this->assertStringContainsString('Under-Sink RO Purification System', $html);
        $this->assertStringNotContainsString(Product::DEMO_CATALOGUE_DISCLAIMER, $html);
        $this->assertStringNotContainsString('product-tag--demo', $html);
        $this->assertStringContainsString('assets/images/products/demo/ro-purifier-white-480.webp', $html);
        $this->assertStringContainsString('assets/images/products/demo/ro-purifier-white.webp', $html);
        $this->assertStringNotContainsString('Sample Product', $html);
        $this->assertStringNotContainsStringIgnoringCase('illustrative', $html);

        $product = Product::query()->where('slug', 'compact-ro-water-purifier')->firstOrFail();
        $this->assertStringContainsString('I am interested in Compact RO Water Purifier', $product->whatsappEnquiryMessage());
        $this->assertStringNotContainsStringIgnoringCase('sample', $product->whatsappEnquiryMessage());
        $this->assertStringNotContainsStringIgnoringCase('illustrative', $product->whatsappEnquiryMessage());
        $this->assertStringContainsString('https://wa.me/919730602146?text=' . rawurlencode($product->whatsappEnquiryMessage()), $html);
        $this->assertStringNotContainsString('"@type":"Product"', $html);

        // Category filtering works accurately across Wall-Mounted, Under-Sink, and Countertop
        $this->get('/products?category=under-sink')
            ->assertStatus(200)
            ->assertSee('Under-Sink RO Purification System', false)
            ->assertDontSee('Countertop RO Water Purifier', false);

        $this->get('/products?category=countertop')
            ->assertStatus(200)
            ->assertSee('Countertop RO Water Purifier', false)
            ->assertDontSee('Under-Sink RO Purification System', false);
    }

    public function test_demo_products_are_hidden_when_demo_mode_is_disabled_without_affecting_real_products(): void
    {
        $this->seed(DemoProductCatalogueSeeder::class);

        $realCategory = ProductCategory::query()->where('slug', 'wall-mounted')->firstOrFail();
        Product::query()->create([
            'name' => 'Hidden Legacy Demo Model',
            'slug' => 'hidden-legacy-demo-model',
            'brand' => 'Legacy Brand',
            'model_number' => 'LB-100',
            'category_id' => $realCategory->id,
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'status' => Product::STATUS_PUBLISHED,
            'is_demo' => true,
            'published_at' => now(),
        ]);

        config(['business.product_demo_mode' => false]);

        $productsHtml = $this->get('/products')->assertStatus(200)->getContent();
        $this->assertStringContainsString('Wall-Mounted RO Purifier - Classic White', $productsHtml);
        $this->assertStringNotContainsString('Hidden Legacy Demo Model', $productsHtml);
        $this->assertStringNotContainsString(Product::DEMO_CATALOGUE_DISCLAIMER, $productsHtml);

        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('Wall-Mounted RO Purifier - Classic White', $homeHtml);
        $this->assertStringNotContainsString('Hidden Legacy Demo Model', $homeHtml);
    }

    public function test_admin_can_view_products_edit_with_image_library_and_update_product_details(): void
    {
        $this->seed(DemoProductCatalogueSeeder::class);

        $demoItem = Product::query()->where('slug', 'wall-mounted-ro-purifier-classic-white')->firstOrFail();

        // Admin index shows products without Sample/Demo labels
        $indexHtml = $this->actingAs($this->admin)
            ->get(route('admin.products.index'))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringNotContainsString('Demo Products', $indexHtml);
        $this->assertStringNotContainsString('Sample Catalogue Mode', $indexHtml);
        $this->assertStringNotContainsString('Sample / Demo Only', $indexHtml);
        $this->assertStringContainsString($demoItem->name, $indexHtml);

        // Edit page includes visual gallery of all 6 studio product images without Sample/Illustrative labels
        $editHtml = $this->actingAs($this->admin)
            ->get(route('admin.products.edit', $demoItem->id))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringContainsString('Product Image Library', $editHtml);
        $this->assertStringNotContainsString('Illustrative Only', $editHtml);
        $this->assertStringNotContainsString('name="is_demo"', $editHtml);
        $this->assertStringContainsString('ro-purifier-dark-glass-480.webp', $editHtml);

        // Convert sample entry into genuine owner product
        $this->actingAs($this->admin)->put(route('admin.products.update', $demoItem->id), [
            'name' => 'Aarav Selected Wall RO 12L',
            'slug' => 'aarav-selected-wall-ro-12l',
            'brand' => 'Confirmed Brand',
            'model_number' => 'CB-120',
            'category_id' => $demoItem->category_id,
            'short_description' => 'Owner-confirmed domestic wall-mounted RO water purifier.',
            'full_description' => 'Actual customer-facing purifier details supplied by owner.',
            'main_image' => $this->fakePngUpload('actual-owner-photo.png'),
            'main_image_alt' => 'Verified owner purifier photograph',
            'specs' => [
                ['name' => 'Purifier Type', 'value' => 'RO + UV'],
            ],
            'price' => '13500',
            'price_display_mode' => Product::PRICE_SHOW,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'status' => Product::STATUS_PUBLISHED,
            'is_featured' => '1',
            'display_order' => 0,
            'submit_action' => 'save',
        ])->assertRedirect(route('admin.products.edit', $demoItem->id));

        $demoItem->refresh();
        $this->assertFalse($demoItem->is_demo);
        $this->assertNotNull($demoItem->main_image_path);
        Storage::disk('public')->assertExists($demoItem->main_image_path);
        // Bundled public/assets demo image remains intact on disk even after owner replacement
        $this->assertFileExists(public_path('assets/images/products/demo/ro-purifier-white.webp'));

        // Public /products renders converted product cleanly without sample disclaimer;
        // WhatsApp message switches to real-product wording
        $this->get('/products?category=wall-mounted&q=Aarav+Selected')
            ->assertStatus(200)
            ->assertSee('Aarav Selected Wall RO 12L', false)
            ->assertSee('Confirmed Brand', false)
            ->assertSee('CB-120', false)
            ->assertSee('₹13,500', false)
            ->assertDontSee(Product::DEMO_CATALOGUE_DISCLAIMER, false);

        // Re-running demo seeder later never overwrites this converted non-demo product
        $this->seed(DemoProductCatalogueSeeder::class);
        $converted = Product::query()->where('slug', 'aarav-selected-wall-ro-12l')->firstOrFail();
        $this->assertFalse($converted->is_demo);
    }
}
