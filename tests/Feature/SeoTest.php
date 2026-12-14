<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogSlugRedirect;
use App\Models\PageSeo;
use App\Models\User;
use Database\Seeders\PageSeoSeeder;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    private function enableProductionSeo(string $url = 'https://aarav-enterprises.test'): void
    {
        config([
            'seo.indexing_enabled' => true,
            'app.url' => $url,
        ]);
    }

    public function test_staging_indexing_disabled_applies_noindex_hides_canonicals_and_blocks_sitemap_urls(): void
    {
        config([
            'seo.indexing_enabled' => false,
            'app.url' => 'http://localhost:8000',
        ]);

        foreach (['/', '/about', '/products', '/services', '/blog'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('<meta name="robots" content="noindex, nofollow">', false);
            $response->assertDontSee('<link rel="canonical"', false);
        }

        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $robots->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $robots->assertSee("User-agent: *\nDisallow: /", false);
        $robots->assertDontSee('Sitemap:', false);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $sitemap->assertDontSee('<url>', false);
        $sitemap->assertDontSee('localhost', false);
    }

    public function test_production_five_pages_have_unique_metadata_canonical_and_robots(): void
    {
        $this->enableProductionSeo();

        $expectedCanonicals = [
            '/' => 'https://aarav-enterprises.test/',
            '/about' => 'https://aarav-enterprises.test/about',
            '/products' => 'https://aarav-enterprises.test/products',
            '/services' => 'https://aarav-enterprises.test/services',
            '/blog' => 'https://aarav-enterprises.test/blog',
        ];

        $titles = [];
        $descriptions = [];

        foreach ($expectedCanonicals as $uri => $canonical) {
            $html = $this->get($uri)->assertStatus(200)->getContent();

            $this->assertStringContainsString('<meta name="robots" content="index, follow">', $html);
            $this->assertStringContainsString("<link rel=\"canonical\" href=\"{$canonical}\">", $html);
            $this->assertStringContainsString("<meta property=\"og:url\" content=\"{$canonical}\">", $html);

            $this->assertSame(1, preg_match('/<title>(.*?)<\/title>/is', $html, $t));
            $this->assertSame(1, preg_match('/<meta name="description" content="(.*?)">/is', $html, $d));
            $titles[] = trim($t[1]);
            $descriptions[] = trim($d[1]);
        }

        $this->assertCount(5, array_unique($titles));
        $this->assertCount(5, array_unique($descriptions));
    }

    public function test_sitemap_includes_only_eligible_canonical_urls_and_updates_dynamically(): void
    {
        $this->enableProductionSeo();
        $admin = $this->createAdmin();

        $published = Blog::query()->create([
            'title' => 'Indexable RO Guide',
            'slug' => 'indexable-ro-guide',
            'excerpt' => 'Guide excerpt.',
            'body' => 'Body content.',
            'body_html' => '<p>Body content.</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->subHour(),
            'is_indexable' => true,
        ]);

        Blog::query()->create([
            'title' => 'Draft Guide',
            'slug' => 'draft-guide',
            'body' => 'Draft content.',
            'body_html' => '<p>Draft content.</p>',
            'author_id' => $admin->id,
            'status' => 'draft',
            'is_indexable' => true,
        ]);

        Blog::query()->create([
            'title' => 'Future Guide',
            'slug' => 'future-guide',
            'body' => 'Future content.',
            'body_html' => '<p>Future content.</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->addDay(),
            'is_indexable' => true,
        ]);

        Blog::query()->create([
            'title' => 'Noindex Published Guide',
            'slug' => 'noindex-published-guide',
            'body' => 'Noindex content.',
            'body_html' => '<p>Noindex content.</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->subMinutes(10),
            'is_indexable' => false,
        ]);

        BlogSlugRedirect::query()->create([
            'blog_id' => $published->id,
            'old_slug' => 'retired-old-slug',
        ]);

        PageSeo::ensureDefaultsExist();
        PageSeo::query()->where('page_key', 'about')->update(['is_indexable' => false]);

        $xml = $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->getContent();

        $parsed = simplexml_load_string($xml);
        $this->assertNotFalse($parsed);

        $locs = [];
        foreach ($parsed->url as $urlNode) {
            $locs[] = (string) $urlNode->loc;
        }

        $this->assertSame(count($locs), count(array_unique($locs)), 'Sitemap should not contain duplicate URLs.');
        $this->assertContains('https://aarav-enterprises.test/', $locs);
        $this->assertContains('https://aarav-enterprises.test/products', $locs);
        $this->assertContains('https://aarav-enterprises.test/services', $locs);
        $this->assertContains('https://aarav-enterprises.test/blog', $locs);
        $this->assertContains('https://aarav-enterprises.test/blog/indexable-ro-guide', $locs);

        $this->assertNotContains('https://aarav-enterprises.test/about', $locs);
        $this->assertNotContains('https://aarav-enterprises.test/blog/draft-guide', $locs);
        $this->assertNotContains('https://aarav-enterprises.test/blog/future-guide', $locs);
        $this->assertNotContains('https://aarav-enterprises.test/blog/noindex-published-guide', $locs);
        $this->assertNotContains('https://aarav-enterprises.test/blog/retired-old-slug', $locs);

        // Unpublishing immediately updates sitemap cache
        $published->update(['status' => 'draft']);
        $updatedXml = $this->get('/sitemap.xml')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('indexable-ro-guide', $updatedXml);
    }

    public function test_robots_txt_in_production_allows_crawling_and_exposes_sitemap(): void
    {
        $this->enableProductionSeo();

        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('Allow: /', false);
        $response->assertSee('Sitemap: https://aarav-enterprises.test/sitemap.xml', false);
        $response->assertDontSee('Disallow: /admin', false);
    }

    public function test_canonical_redirect_middleware_normalizes_host_scheme_and_trailing_slash_when_enabled(): void
    {
        $this->enableProductionSeo();
        config(['seo.enforce_canonical_redirects' => true]);

        // 1. Non-canonical host and HTTP scheme 301-redirect to canonical HTTPS host
        $this->get('http://www.aarav-enterprises.test/about')
            ->assertStatus(301)
            ->assertRedirect('https://aarav-enterprises.test/about');

        // 2. Trailing slash 301-redirects through the real HTTP Kernel (bypassing TestCase trim)
        $kernel = app(Kernel::class);
        $trailingSlashResponse = $kernel->handle(Request::create('https://aarav-enterprises.test/about/', 'GET'));
        $this->assertSame(301, $trailingSlashResponse->getStatusCode());
        $this->assertSame('https://aarav-enterprises.test/about', $trailingSlashResponse->headers->get('Location'));

        // 3. Pagination on /blog?page=2 keeps self-canonical with ?page=2
        $admin = $this->createAdmin();
        for ($i = 1; $i <= 11; $i++) {
            Blog::query()->create([
                'title' => "Paged Article {$i}",
                'slug' => "paged-article-{$i}",
                'body' => 'Body content.',
                'body_html' => '<p>Body content.</p>',
                'author_id' => $admin->id,
                'status' => 'published',
                'published_at' => now()->subMinutes(15 - $i),
            ]);
        }

        $page2 = $this->get('https://aarav-enterprises.test/blog?page=2')->assertStatus(200)->getContent();
        $this->assertStringContainsString('<link rel="canonical" href="https://aarav-enterprises.test/blog?page=2">', $page2);
    }

    public function test_json_ld_structured_data_is_valid_honest_and_matches_visible_content(): void
    {
        $this->enableProductionSeo();
        $admin = $this->createAdmin();

        $blog = Blog::query()->create([
            'title' => 'Understanding RO Servicing Enquiries',
            'slug' => 'understanding-ro-servicing-enquiries',
            'excerpt' => 'What to share when calling Aarav Enterprises.',
            'body' => 'Detailed guidance.',
            'body_html' => '<p>Detailed guidance.</p>',
            'author_id' => $admin->id,
            'author_name' => 'Aarav Enterprises',
            'status' => 'published',
            'published_at' => now()->subHour(),
            'is_indexable' => true,
        ]);

        // 1. Homepage defaults to Organization (unverified storefront address is not exposed in schema)
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $homeSchema = $this->extractJsonLd($homeHtml);
        $homeTypes = array_column($homeSchema['@graph'], '@type');

        $this->assertContains('Organization', $homeTypes);
        $this->assertNotContains('LocalBusiness', $homeTypes);
        $this->assertNotContains('AggregateRating', $homeTypes);
        $this->assertNotContains('FAQPage', $homeTypes);
        $this->assertStringNotContainsString('alternateName', json_encode($homeSchema));
        $this->assertStringNotContainsString('AggregateRating', $homeHtml);

        // 2. When owner confirms storefront operating model, LocalBusiness with verified PostalAddress is emitted
        config([
            'business.schema.operating_model' => 'storefront',
            'business.schema.local_business_verified' => true,
        ]);

        $aboutHtml = $this->get('/about')->assertStatus(200)->getContent();
        $aboutSchema = $this->extractJsonLd($aboutHtml);
        $aboutTypes = array_column($aboutSchema['@graph'], '@type');

        $this->assertContains('LocalBusiness', $aboutTypes);
        $this->assertContains('BreadcrumbList', $aboutTypes);

        // 3. BlogPosting JSON-LD on published article
        $blogHtml = $this->get('/blog/understanding-ro-servicing-enquiries')->assertStatus(200)->getContent();
        $blogSchema = $this->extractJsonLd($blogHtml);
        $blogTypes = array_column($blogSchema['@graph'], '@type');

        $this->assertContains('BlogPosting', $blogTypes);
        $this->assertContains('BreadcrumbList', $blogTypes);

        $posting = collect($blogSchema['@graph'])->firstWhere('@type', 'BlogPosting');
        $this->assertSame('Understanding RO Servicing Enquiries', $posting['headline']);
        $this->assertStringContainsString('+05:30', $posting['datePublished']);
        $this->assertSame('Aarav Enterprises', $posting['author']['name']);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractJsonLd(string $html): array
    {
        $matched = preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/is', $html, $matches);
        $this->assertSame(1, $matched, 'Expected JSON-LD script block in HTML.');

        $decoded = json_decode($matches[1], true);
        $this->assertIsArray($decoded);
        $this->assertSame('https://schema.org', $decoded['@context'] ?? null);
        $this->assertIsArray($decoded['@graph'] ?? null);

        return $decoded;
    }

    public function test_seeded_five_pages_render_unique_db_metadata_single_h1_and_no_meta_keywords_tag(): void
    {
        $this->seed(PageSeoSeeder::class);
        $this->enableProductionSeo();

        $pages = [
            '/' => 'home',
            '/about' => 'about',
            '/products' => 'products',
            '/services' => 'services',
            '/blog' => 'blog',
        ];

        $renderedTitles = [];
        $renderedDescriptions = [];

        foreach ($pages as $uri => $pageKey) {
            $pageSeo = PageSeo::query()->where('page_key', $pageKey)->firstOrFail();
            $html = $this->get($uri)->assertStatus(200)->getContent();

            $this->assertStringContainsString('<title>' . e($pageSeo->seo_title) . '</title>', $html);
            $this->assertStringContainsString('<meta name="description" content="' . e($pageSeo->meta_description) . '">', $html);
            $this->assertStringNotContainsString('<meta name="keywords"', $html);
            $this->assertSame(1, preg_match_all('/<h1\b/i', $html));

            $renderedTitles[] = $pageSeo->seo_title;
            $renderedDescriptions[] = $pageSeo->meta_description;
        }

        $this->assertCount(5, array_unique($renderedTitles));
        $this->assertCount(5, array_unique($renderedDescriptions));
    }
}
