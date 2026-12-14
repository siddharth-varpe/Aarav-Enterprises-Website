<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Services\BlogImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_security_headers_csp_and_admin_no_store_cache_control(): void
    {
        $publicResponse = $this->get('/');
        $publicResponse->assertStatus(200);
        $publicResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $publicResponse->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $publicResponse->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $publicResponse->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $csp = (string) $publicResponse->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringNotContainsString('admin-', $publicResponse->getContent());

        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $adminResponse = $this->get('/admin/dashboard');
        $adminResponse->assertStatus(200);
        $adminResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $cacheControl = (string) $adminResponse->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertDoesNotMatchRegularExpression('/on(click|submit|change|load|error)=/i', $adminResponse->getContent());

        $blogsResponse = $this->get('/admin/blogs');
        $blogsResponse->assertStatus(200);
        $this->assertDoesNotMatchRegularExpression('/on(click|submit|change|load|error)=/i', $blogsResponse->getContent());
    }

    public function test_public_blog_listing_and_admin_listing_have_no_n_plus_one_queries(): void
    {
        $admin = $this->createAdmin();
        $categories = collect(['Care', 'Repairs', 'Buying'])->map(fn (string $name) => BlogCategory::query()->create([
            'name' => $name,
            'slug' => strtolower($name),
        ]));

        for ($i = 1; $i <= 10; $i++) {
            Blog::query()->create([
                'title' => "Query Check Guide {$i}",
                'slug' => "query-check-guide-{$i}",
                'excerpt' => 'Excerpt text.',
                'body' => 'Body text.',
                'body_html' => '<p>Body text.</p>',
                'author_id' => $admin->id,
                'category_id' => $categories[$i % 3]->id,
                'status' => 'published',
                'published_at' => now()->subMinutes(15 - $i),
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/blog')->assertStatus(200);
        $publicQueries = DB::getQueryLog();
        DB::disableQueryLog();

        // Expected: page_seo, featured check, count, paginated blogs, eager categories, eager authors, active categories <= 8
        $this->assertLessThanOrEqual(8, count($publicQueries), 'Unexpected N+1 queries on public /blog.');

        $this->actingAs($admin);
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/admin/blogs')->assertStatus(200);
        $adminQueries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertLessThanOrEqual(7, count($adminQueries), 'Unexpected N+1 queries on /admin/blogs.');
    }

    public function test_image_deletion_preserves_shared_images_and_removes_orphans(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $service = app(BlogImageService::class);

        $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('shared.png', $pngData);
        $path = $service->storeUploadedImage($file, 'blog/featured');

        $blogA = Blog::query()->create([
            'title' => 'Blog A',
            'slug' => 'blog-a',
            'body' => 'Body A',
            'body_html' => '<p>Body A</p>',
            'featured_image_path' => $path,
            'author_id' => $admin->id,
            'status' => 'draft',
        ]);

        $blogB = Blog::query()->create([
            'title' => 'Blog B',
            'slug' => 'blog-b',
            'body' => 'Body B',
            'body_html' => '<p>Body B</p>',
            'featured_image_path' => $path,
            'author_id' => $admin->id,
            'status' => 'draft',
        ]);

        $this->actingAs($admin);

        // Deleting Blog A must NOT delete the shared image used by Blog B
        $this->delete(route('admin.blogs.destroy', $blogA->id))->assertRedirect();
        Storage::disk('public')->assertExists($path);

        // Deleting Blog B removes the last reference, so the image is cleaned up
        $this->delete(route('admin.blogs.destroy', $blogB->id))->assertRedirect();
        Storage::disk('public')->assertMissing($path);
    }

    public function test_404_error_page_is_branded_and_noindex_without_leaking_internals(): void
    {
        config(['app.debug' => false]);

        $response = $this->get('/non-existent-page-check');

        $response->assertStatus(404);
        $response->assertSee('Aarav Enterprises', false);
        $response->assertSee('noindex, nofollow', false);
        $response->assertDontSee('Stack trace', false);
        $response->assertDontSee(base_path(), false);
    }

    public function test_trusted_proxy_https_headers_generate_https_asset_urls(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.1',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'aarav-enterprises.vercel.app',
            'HTTP_HOST' => 'aarav-enterprises.vercel.app',
        ])->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();
        $this->assertStringContainsString('https://aarav-enterprises.vercel.app/build/assets/', $html);
        $this->assertStringNotContainsString('http://aarav-enterprises.vercel.app/build/', $html);
    }

    public function test_public_pages_render_gracefully_when_database_is_unavailable(): void
    {
        $originalDefault = config('database.default');

        try {
            config([
                'database.connections.empty_sqlite' => [
                    'driver' => 'sqlite',
                    'database' => ':memory:',
                    'prefix' => '',
                ],
                'database.default' => 'empty_sqlite',
            ]);

            foreach (['/', '/about', '/products', '/services', '/blog', '/sitemap.xml'] as $path) {
                $this->get($path)->assertStatus(200);
            }

            $this->get('/blog/non-existent-article')->assertStatus(404);
        } finally {
            config(['database.default' => $originalDefault]);
            DB::purge('empty_sqlite');
        }
    }
}
