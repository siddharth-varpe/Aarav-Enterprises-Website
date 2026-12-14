<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'seo.indexing_enabled' => true,
            'app.url' => 'https://aarav-enterprises.test',
        ]);
    }

    public function test_all_five_primary_public_routes_render_successfully(): void
    {
        $routes = [
            '/' => 'RO Water Purifier Sales &amp; Service in Rahatani, Pune',
            '/about' => 'About Aarav Enterprises',
            '/products' => 'RO Water Purifiers',
            '/services' => 'RO Water Purifier Repair &amp; Services',
            '/blog' => 'RO Water Purification, Explained.',
        ];

        foreach ($routes as $uri => $expectedHeading) {
            $response = $this->get($uri);

            $response->assertStatus(200);
            $response->assertSee($expectedHeading, false);
            $response->assertSee('Aarav Enterprises', false);
            $response->assertSee('tel:+919730602146', false);
            $response->assertSee('https://wa.me/919730602146', false);
            $response->assertSee('aaraventerprises02015@gmail.com', false);
            $response->assertSee('mobile-contact-bar', false);
            $response->assertDontSee('name="keywords"', false);
            $response->assertDontSee('noindex, nofollow', false);

            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        }
    }

    public function test_each_page_has_exactly_one_h1_and_unique_title(): void
    {
        $titles = [];

        foreach (['/', '/about', '/products', '/services', '/blog'] as $uri) {
            $html = $this->get($uri)->getContent();

            $this->assertSame(1, preg_match_all('/<h1\b/i', $html), "Expected exactly one <h1> on {$uri}");
            $this->assertSame(1, preg_match('/<title>(.*?)<\/title>/is', $html, $matches));
            $titles[] = trim($matches[1]);
        }

        $this->assertCount(5, array_unique($titles));
    }

    public function test_navigation_links_and_active_state_are_consistent(): void
    {
        $aboutHtml = $this->get('/about')->getContent();

        $this->assertStringContainsString('href="' . route('public.home') . '"', $aboutHtml);
        $this->assertStringContainsString('href="' . route('public.products') . '"', $aboutHtml);
        $this->assertStringContainsString('href="' . route('public.services') . '"', $aboutHtml);
        $this->assertStringContainsString('href="' . route('public.blog.index') . '"', $aboutHtml);
        $this->assertMatchesRegularExpression('/href="' . preg_quote(route('public.about'), '/') . '"[^>]*aria-current="page"/s', $aboutHtml);
    }

    public function test_products_page_has_intentional_empty_state_without_fabricated_specs(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Product Listings Pending Owner Confirmation', false);
        $response->assertDontSee('TDS', false);
        $response->assertDontSee('UV technology', false);
        $response->assertDontSee('filtration stages', false);
    }

    public function test_services_page_contains_only_confirmed_offerings(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('RO Purifier Repair', false);
        $response->assertSee('RO Purifier Servicing', false);
        $response->assertDontSee('24/7', false);
        $response->assertDontSee('Annual maintenance contract', false);
        $response->assertDontSee('Doorstep', false);
    }

    public function test_blog_index_empty_state_and_404_for_missing_slug(): void
    {
        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('Articles Are Being Prepared for Publication', false);

        $this->get('/blog/sample-article-slug')->assertStatus(404);
    }

    public function test_blog_detail_template_renders_cleanly_for_cms_integration(): void
    {
        $html = view('public.blog.show', [
            'article' => [
                'title' => 'Sample Article Title',
                'slug' => 'sample-article-title',
                'category' => 'Maintenance',
                'author' => 'Aarav Enterprises',
                'published_at' => '2026-12-11',
                'updated_at' => '2026-12-11',
                'featured_image' => null,
                'body' => '<p>Sample editorial content.</p>',
            ],
            'relatedArticles' => [],
        ])->render();

        $this->assertStringContainsString('Sample Article Title', $html);
        $this->assertStringContainsString('Sample editorial content.', $html);
    }

    public function test_phase_4_seo_routes_are_exposed_and_operational(): void
    {
        $this->get('/sitemap.xml')->assertStatus(200);
        $this->get('/robots.txt')->assertStatus(200);
    }

    public function test_vite_manifest_and_built_assets_are_referenced_on_public_pages(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('build/manifest.json')), true);
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($manifest['resources/css/app.css']['file'], false);
        $response->assertSee($manifest['resources/js/app.js']['file'], false);
        $this->assertFileExists(public_path('build/' . $manifest['resources/css/app.css']['file']));
        $this->assertFileExists(public_path('build/' . $manifest['resources/js/app.js']['file']));
    }

    public function test_integrated_product_and_service_photography_assets_render_with_performance_attributes(): void
    {
        $expectedFiles = [
            'assets/images/hero/aarav-ro-purifier-hero.webp',
            'assets/images/hero/aarav-ro-purifier-hero-640.webp',
            'assets/images/hero/aarav-ro-purifier-hero-mobile.webp',
            'assets/images/products/domestic-ro-water-purifier.webp',
            'assets/images/products/domestic-ro-water-purifier-640.webp',
            'assets/images/services/ro-purifier-repair-technician.webp',
            'assets/images/services/ro-purifier-repair-technician-640.webp',
            'assets/images/services/ro-servicing-process.webp',
            'assets/images/services/ro-servicing-process-640.webp',
            'assets/images/services/water-filtration-equipment.webp',
            'assets/images/services/water-filtration-equipment-640.webp',
        ];

        foreach ($expectedFiles as $relativePath) {
            $this->assertFileExists(public_path($relativePath));
        }

        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('aarav-ro-purifier-hero.webp', $homeHtml);
        $this->assertStringContainsString('aarav-ro-purifier-hero-mobile.webp', $homeHtml);
        $this->assertStringContainsString('hero-stage__title-accent', $homeHtml);
        $this->assertStringContainsString('fetchpriority="high"', $homeHtml);
        $this->assertStringContainsString('loading="eager"', $homeHtml);
        $this->assertStringContainsString('domestic-ro-water-purifier.webp', $homeHtml);
        $this->assertStringContainsString('ro-purifier-repair-technician.webp', $homeHtml);
        $this->assertStringContainsString('ro-servicing-process.webp', $homeHtml);
        $this->assertStringContainsString('water-filtration-equipment.webp', $homeHtml);
        $this->assertStringContainsString('loading="lazy"', $homeHtml);

        $productsHtml = $this->get('/products')->assertStatus(200)->getContent();
        $this->assertStringContainsString('catalogue-header', $productsHtml);
        $this->assertStringContainsString('water-filtration-equipment.webp', $productsHtml);
        $this->assertStringNotContainsString('page-hero-split', $productsHtml);

        $servicesHtml = $this->get('/services')->assertStatus(200)->getContent();
        $this->assertStringContainsString('services-hero', $servicesHtml);
        $this->assertStringContainsString('water-filtration-equipment.webp', $servicesHtml);
        $this->assertStringContainsString('ro-purifier-repair-technician.webp', $servicesHtml);
        $this->assertStringContainsString('ro-servicing-process.webp', $servicesHtml);
        $this->assertStringContainsString('service-entry--reversed', $servicesHtml);

        $aboutHtml = $this->get('/about')->assertStatus(200)->getContent();
        $this->assertStringContainsString('about-editorial-hero', $aboutHtml);
        $this->assertStringContainsString('water-filtration-equipment.webp', $aboutHtml);
        $this->assertStringContainsString('ro-servicing-process.webp', $aboutHtml);

        $this->assertFileExists(public_path('assets/fonts/jakarta-700.woff2'));
        $this->assertFileExists(public_path('assets/fonts/inter-400.woff2'));
        $this->assertStringContainsString('jakarta-700.woff2', $homeHtml);
        $this->assertStringContainsString('hero-stage', $homeHtml);
        $this->assertStringContainsString('process-track', $homeHtml);
    }

    public function test_homepage_showcases_published_products_dynamically_when_available(): void
    {
        $product = \App\Models\Product::query()->create([
            'name' => 'Showroom Featured Unit',
            'slug' => 'showroom-featured-unit',
            'brand' => 'Verified Brand',
            'model_number' => 'SF-1',
            'short_description' => 'Verified summary on homepage showcase.',
            'price_display_mode' => \App\Models\Product::PRICE_CONTACT,
            'availability_status' => \App\Models\Product::AVAIL_AVAILABLE,
            'status' => \App\Models\Product::STATUS_PUBLISHED,
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $html = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('Showroom Featured Unit', $html);
        $this->assertStringContainsString('#product-' . $product->slug, $html);
        $this->assertStringContainsString('Contact for Price', $html);
    }
}
