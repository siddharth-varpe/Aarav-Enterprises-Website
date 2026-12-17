<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCatalogueTest extends TestCase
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
        ]);
    }

    private function fakePngUpload(string $filename = 'purifier.png'): UploadedFile
    {
        // Valid 2x2 RGBA PNG binary
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAYAAABytg0kAAAAFElEQVR42mNkYGBgYGRkZGBgYAAAAQAAAgHjZ8kAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBytes ?: '');
    }

    public function test_unauthenticated_and_non_admin_users_are_blocked_from_product_admin_routes(): void
    {
        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->get('/admin/products')->assertRedirect(route('admin.login'));
        $this->get('/admin/products/create')->assertRedirect(route('admin.login'));
        $this->post('/admin/products', [])->assertRedirect(route('admin.login'));
        $this->get('/admin/product-categories')->assertRedirect(route('admin.login'));
        $this->post('/admin/product-categories', [])->assertRedirect(route('admin.login'));

        $this->actingAs($regularUser)->get('/admin/products')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/product-categories')->assertForbidden();
        $this->actingAs($regularUser)->post('/admin/products', ['name' => 'Unauthorized'])->assertForbidden();
    }

    public function test_admin_can_manage_categories_and_deleting_category_preserves_products(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.product-categories.store'), [
                'name' => 'Wall Mounted RO',
                'slug' => 'wall-mounted-ro',
                'description' => 'Domestic wall-mounted units',
                'image' => $this->fakePngUpload('cat.png'),
                'image_alt' => 'Wall mounted RO category image',
                'is_active' => '1',
                'display_order' => 1,
            ])
            ->assertRedirect(route('admin.product-categories.index'));

        $category = ProductCategory::query()->where('slug', 'wall-mounted-ro')->firstOrFail();
        $this->assertTrue($category->is_active);
        Storage::disk('public')->assertExists($category->image_path);

        $product = Product::query()->create([
            'name' => 'Owner Purifier A',
            'slug' => 'owner-purifier-a',
            'category_id' => $category->id,
            'status' => Product::STATUS_PUBLISHED,
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'published_at' => now(),
        ]);

        // Deleting category leaves product intact with category_id = null and removes category image
        $catImage = $category->image_path;
        $this->actingAs($this->admin)
            ->delete(route('admin.product-categories.destroy', $category->id))
            ->assertRedirect(route('admin.product-categories.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => null,
        ]);
        Storage::disk('public')->assertMissing($catImage);
    }

    public function test_full_admin_product_lifecycle_draft_preview_publish_edit_unpublish_delete(): void
    {
        $category = ProductCategory::query()->create([
            'name' => 'Domestic Purifiers',
            'slug' => 'domestic-purifiers',
            'is_active' => true,
        ]);

        $secondCategory = ProductCategory::query()->create([
            'name' => 'Under-Sink Units',
            'slug' => 'under-sink-units',
            'is_active' => true,
        ]);

        // 1. Create product as Draft with main photo, additional photos, specs, price, XSS test payload
        $response = $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => 'Aqua Sample Model X',
            'slug' => 'aqua-sample-model-x',
            'brand' => 'Aarav Selected',
            'model_number' => 'AE-100',
            'category_id' => $category->id,
            'short_description' => 'Domestic purifier with verified details.',
            'full_description' => "<script>alert('xss')</script>\nConfirmed description **point**\n<img src=x onerror=alert(2)>",
            'main_image' => $this->fakePngUpload('main.png'),
            'main_image_alt' => 'Aqua Sample Model X front view',
            'additional_images' => [
                $this->fakePngUpload('extra1.png'),
                $this->fakePngUpload('extra2.png'),
            ],
            'additional_image_alts' => ['Side view', 'Faucet close-up'],
            'specs' => [
                ['name' => 'Purifier Type', 'value' => 'RO'],
                ['name' => 'Model Code', 'value' => 'AE-100'],
            ],
            'price' => '14500',
            'offer_price' => '12990',
            'price_display_mode' => Product::PRICE_SHOW,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'status' => Product::STATUS_DRAFT,
            'is_featured' => '1',
            'display_order' => 1,
            'submit_action' => 'draft',
        ]);

        $product = Product::query()->where('slug', 'aqua-sample-model-x')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product->id));

        // XSS payload sanitized before saving
        $this->assertStringNotContainsString('<script>', (string) $product->full_description_html);
        $this->assertStringNotContainsString('onerror', (string) $product->full_description_html);
        $this->assertStringContainsString('Confirmed description', (string) $product->full_description_html);

        $this->assertNotNull($product->main_image_path);
        Storage::disk('public')->assertExists($product->main_image_path);
        $this->assertCount(2, $product->images);
        $this->assertCount(2, $product->specifications);

        // 2. Draft is hidden from public /products, visible in protected preview
        $this->get('/products')
            ->assertStatus(200)
            ->assertDontSee('Aqua Sample Model X', false)
            ->assertSee('Looking for an RO water purifier?', false);

        $this->actingAs($this->admin)
            ->get(route('admin.products.preview', $product->id))
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Aqua Sample Model X', false)
            ->assertSee('Purifier Type', false);

        // 3. Publish product -> appears publicly on /products with specs, price, and WhatsApp enquiry
        $this->actingAs($this->admin)
            ->patch(route('admin.products.publish', $product->id))
            ->assertRedirect();

        $publicHtml = $this->get('/products')->assertStatus(200)->getContent();
        $this->assertStringContainsString('Aqua Sample Model X', $publicHtml);
        $this->assertStringContainsString('Aarav Selected', $publicHtml);
        $this->assertStringContainsString('AE-100', $publicHtml);
        $this->assertStringContainsString('₹12,990', $publicHtml);
        $this->assertStringContainsString('₹14,500', $publicHtml);
        $this->assertStringContainsString('Purifier Type', $publicHtml);
        $this->assertStringContainsString('https://wa.me/919730602146?text=' . rawurlencode($product->whatsappEnquiryMessage()), $publicHtml);
        $this->assertStringNotContainsString('id=' . $product->id, $product->whatsappEnquiryMessage());

        // 4. Replace main image, remove one gallery image, change category, update specs
        $oldMainPath = $product->main_image_path;
        $firstExtra = $product->images->first();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product->id), [
            'name' => 'Aqua Sample Model X Updated',
            'slug' => 'aqua-sample-model-x',
            'brand' => 'Aarav Selected',
            'model_number' => 'AE-100B',
            'category_id' => $secondCategory->id,
            'short_description' => 'Updated summary.',
            'full_description' => 'Updated full overview.',
            'main_image' => $this->fakePngUpload('replacement.png'),
            'main_image_alt' => 'Updated purifier photo',
            'remove_additional_images' => [$firstExtra->id],
            'specs' => [
                ['name' => 'Mounting', 'value' => 'Under-Sink'],
            ],
            'price' => '14500',
            'offer_price' => '',
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_ENQUIRE,
            'status' => Product::STATUS_PUBLISHED,
            'display_order' => 2,
            'submit_action' => 'save',
        ])->assertRedirect(route('admin.products.edit', $product->id));

        $product->refresh();
        $this->assertSame($secondCategory->id, $product->category_id);
        $this->assertNotEquals($oldMainPath, $product->main_image_path);
        Storage::disk('public')->assertMissing($oldMainPath);
        Storage::disk('public')->assertExists($product->main_image_path);
        Storage::disk('public')->assertMissing($firstExtra->image_path);
        $this->assertCount(1, $product->images);
        $this->assertCount(1, $product->specifications);
        $this->assertSame('Under-Sink', $product->specifications->first()->spec_value);

        // 5. Unpublish hides it from public again
        $this->actingAs($this->admin)
            ->patch(route('admin.products.unpublish', $product->id))
            ->assertRedirect();

        $this->get('/products')
            ->assertStatus(200)
            ->assertDontSee('Aqua Sample Model X Updated', false);

        // 6. Delete product removes remaining images
        $remainingMain = $product->main_image_path;
        $remainingExtra = $product->images->first()->image_path;

        $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product->id))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($remainingMain);
        Storage::disk('public')->assertMissing($remainingExtra);
    }

    public function test_public_filtering_search_sorting_pagination_and_hidden_price_protection(): void
    {
        $activeCat = ProductCategory::query()->create([
            'name' => 'Countertop Units',
            'slug' => 'countertop-units',
            'is_active' => true,
            'display_order' => 1,
        ]);

        $inactiveCat = ProductCategory::query()->create([
            'name' => 'Archived Group',
            'slug' => 'archived-group',
            'is_active' => false,
            'display_order' => 2,
        ]);

        // Hidden-price product must never expose 99999 in public HTML or JSON-LD
        Product::query()->create([
            'name' => 'Private Price Purifier',
            'slug' => 'private-price-purifier',
            'brand' => 'BrandZ',
            'model_number' => 'MOD-99',
            'category_id' => $activeCat->id,
            'price' => 99999.00,
            'price_display_mode' => Product::PRICE_HIDE,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'status' => Product::STATUS_PUBLISHED,
            'is_featured' => true,
            'display_order' => 1,
            'published_at' => now(),
        ]);

        Product::query()->create([
            'name' => 'Contact Price Purifier',
            'slug' => 'contact-price-purifier',
            'brand' => 'BrandC',
            'category_id' => $activeCat->id,
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_ENQUIRE,
            'status' => Product::STATUS_PUBLISHED,
            'display_order' => 2,
            'published_at' => now()->subMinute(),
        ]);

        // Create 9 more products to trigger pagination (>9 per page)
        for ($i = 1; $i <= 9; $i++) {
            Product::query()->create([
                'name' => "Standard Unit {$i}",
                'slug' => "standard-unit-{$i}",
                'category_id' => $activeCat->id,
                'price_display_mode' => Product::PRICE_CONTACT,
                'availability_status' => Product::AVAIL_AVAILABLE,
                'status' => Product::STATUS_PUBLISHED,
                'display_order' => 10 + $i,
                'published_at' => now()->subMinutes(10 + $i),
            ]);
        }

        // Draft item should never count or render
        Product::query()->create([
            'name' => 'Hidden Draft Model',
            'slug' => 'hidden-draft-model',
            'category_id' => $activeCat->id,
            'status' => Product::STATUS_DRAFT,
        ]);

        // Base /products checks (N+1 guard via query count)
        DB::enableQueryLog();
        $res = $this->get('/products')->assertStatus(200);
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertLessThanOrEqual(14, count($queries), 'Expected bounded Eloquent queries without N+1.');

        $res->assertSee('Countertop Units', false)
            ->assertDontSee('Archived Group', false)
            ->assertDontSee('Hidden Draft Model', false)
            ->assertSee('Private Price Purifier', false)
            ->assertSee('Contact for Price', false)
            ->assertDontSee('99999', false)
            ->assertDontSee('99,999', false)
            ->assertDontSee('"@type":"Product"', false);

        // Inactive category query returns zero items cleanly and emits noindex
        $this->get('/products?category=archived-group')
            ->assertStatus(200)
            ->assertSee('No Matching RO Products Found', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="https://aarav-enterprises.test/products">', false);

        // Search by model number
        $this->get('/products?q=MOD-99')
            ->assertStatus(200)
            ->assertSee('Private Price Purifier', false)
            ->assertDontSee('Contact Price Purifier', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="https://aarav-enterprises.test/products">', false);

        // Sorting & Page 2 pagination preserve query strings
        $this->get('/products?sort=name_asc&page=2')
            ->assertStatus(200)
            ->assertSee('sort=name_asc', false);
    }

    public function test_security_validation_rejects_invalid_uploads_duplicate_slugs_and_invalid_categories(): void
    {
        Product::query()->create([
            'name' => 'Existing Purifier',
            'slug' => 'existing-purifier',
            'status' => Product::STATUS_DRAFT,
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_ENQUIRE,
        ]);

        $fakePhp = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "bad";');

        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'name' => 'New Attempt',
                'slug' => 'existing-purifier',
                'category_id' => 99999,
                'main_image' => $fakePhp,
                'price_display_mode' => Product::PRICE_CONTACT,
                'availability_status' => Product::AVAIL_ENQUIRE,
                'status' => Product::STATUS_DRAFT,
            ])
            ->assertSessionHasErrors(['slug', 'category_id', 'main_image']);
    }

    public function test_admin_product_dashboard_stats_and_filters_work(): void
    {
        $cat = ProductCategory::query()->create(['name' => 'Filters', 'slug' => 'filters', 'is_active' => true]);

        Product::query()->create([
            'name' => 'Alpha Unit',
            'slug' => 'alpha-unit',
            'category_id' => $cat->id,
            'status' => Product::STATUS_PUBLISHED,
            'availability_status' => Product::AVAIL_OUT_OF_STOCK,
            'is_featured' => true,
            'price_display_mode' => Product::PRICE_CONTACT,
        ]);

        Product::query()->create([
            'name' => 'Beta Draft',
            'slug' => 'beta-draft',
            'status' => Product::STATUS_DRAFT,
            'availability_status' => Product::AVAIL_ENQUIRE,
            'price_display_mode' => Product::PRICE_CONTACT,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index'))
            ->assertStatus(200)
            ->assertSee('Alpha Unit', false)
            ->assertSee('Beta Draft', false);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['availability' => 'out_of_stock']))
            ->assertStatus(200)
            ->assertSee('Alpha Unit', false)
            ->assertDontSee('Beta Draft', false);

        $createHtml = $this->actingAs($this->admin)
            ->get(route('admin.products.create'))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringContainsString('name="price_display_mode"', $createHtml);
        $this->assertStringContainsString('Display Actual Price', $createHtml);
        $this->assertStringContainsString('Hide Price Entirely', $createHtml);
        $this->assertStringNotContainsString("]" . ' /' . '>', $createHtml);
        $this->assertStringNotContainsString("'hide' =&gt;", $createHtml);
        $this->assertStringNotContainsString("'hide' =>", $createHtml);
    }

    public function test_uploaded_product_images_are_served_from_database_media_fallback_when_ephemeral_disk_misses(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => 'Database Backed Photo Unit',
            'slug' => 'db-backed-photo-unit',
            'main_image' => $this->fakePngUpload('db-photo.png'),
            'price_display_mode' => Product::PRICE_CONTACT,
            'availability_status' => Product::AVAIL_AVAILABLE,
            'status' => Product::STATUS_PUBLISHED,
            'submit_action' => 'publish',
        ])->assertRedirect();

        $product = Product::query()->where('slug', 'db-backed-photo-unit')->firstOrFail();
        $this->assertNotNull($product->main_image_path);

        // Simulate ephemeral serverless filesystem clearing /tmp/storage across requests
        \Illuminate\Support\Facades\Storage::disk('public')->delete($product->main_image_path);

        $response = $this->get('/storage/' . $product->main_image_path);
        $response->assertStatus(200);
        $this->assertStringStartsWith('image/', (string) $response->headers->get('Content-Type'));
    }
}
