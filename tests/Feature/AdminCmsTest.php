<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\PageSeo;
use App\Models\User;
use Database\Seeders\BlogSeeder;
use Database\Seeders\PageSeoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_admin_create_command_provisions_admin_user(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Administrator full name', 'Aarav Owner')
            ->expectsQuestion('Administrator email address', 'owner@aarav.test')
            ->expectsQuestion('Administrator password (minimum 8 characters)', 'StrongPass123!')
            ->expectsQuestion('Confirm password', 'StrongPass123!')
            ->assertExitCode(0);

        $user = User::query()->where('email', 'owner@aarav.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->isAdmin());
    }

    public function test_no_public_registration_route_exists(): void
    {
        $this->get('/register')->assertStatus(404);
    }

    public function test_unauthenticated_and_non_admin_users_cannot_access_admin_routes(): void
    {
        $protected = [
            ['GET', '/admin/dashboard'],
            ['GET', '/admin/blogs'],
            ['GET', '/admin/blogs/create'],
            ['GET', '/admin/page-seo'],
            ['POST', '/admin/blogs'],
        ];

        foreach ($protected as [$method, $uri]) {
            $this->call($method, $uri)->assertRedirect(route('admin.login'));
        }

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser);

        foreach ($protected as [$method, $uri]) {
            $this->call($method, $uri)->assertStatus(403);
        }
    }

    public function test_admin_login_logout_and_invalid_credentials_behave_securely(): void
    {
        $admin = $this->createAdmin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_blog_lifecycle_draft_preview_publish_unpublish_delete_and_xss_sanitization(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $category = BlogCategory::query()->create([
            'name' => 'Water Care',
            'slug' => 'water-care',
        ]);

        // Tiny valid 1x1 PNG
        $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('purifier.png', $pngData);

        // 1. Create draft with malicious script in markdown to verify sanitization
        $response = $this->post('/admin/blogs', [
            'title' => 'How to Prepare for RO Service',
            'slug' => 'prepare-for-ro-service',
            'excerpt' => 'Practical steps before booking an RO purifier service.',
            'body' => "## Heading\n\n<script>alert('xss')</script>\n\n[Click](javascript:alert(1)) and **safe text**.",
            'featured_image' => $image,
            'featured_image_alt' => 'RO water purifier unit',
            'category_id' => $category->id,
            'status' => 'draft',
            'seo_title' => 'Prepare for RO Service | Aarav Enterprises',
            'meta_description' => 'Practical checklist before requesting RO water purifier service in Rahatani, Pune.',
            'focus_keyword' => 'RO service',
            'supporting_keywords_input' => 'RO maintenance, Rahatani Pune',
            'submit_action' => 'draft',
        ]);

        $blog = Blog::query()->where('slug', 'prepare-for-ro-service')->firstOrFail();
        $response->assertRedirect(route('admin.blogs.edit', $blog->id));

        $this->assertSame('draft', $blog->status);
        $this->assertNotNull($blog->featured_image_path);
        Storage::disk('public')->assertExists($blog->featured_image_path);
        $this->assertStringNotContainsString('<script>', $blog->body_html);
        $this->assertStringNotContainsString('javascript:', $blog->body_html);
        $this->assertStringContainsString('<strong>safe text</strong>', $blog->body_html);

        // 2. Draft is hidden publicly, but accessible in admin preview with noindex
        auth()->logout();
        $this->get('/blog')->assertStatus(200)->assertDontSee('How to Prepare for RO Service');
        $this->get('/blog/prepare-for-ro-service')->assertStatus(404);

        $this->actingAs($admin);
        $this->get(route('admin.blogs.preview', $blog->id))
            ->assertStatus(200)
            ->assertSee('How to Prepare for RO Service')
            ->assertSee('noindex, nofollow');

        // 3. Publish article and verify public listing + detail page
        $this->patch(route('admin.blogs.publish', $blog->id))->assertRedirect();
        $blog->refresh();
        $this->assertSame('published', $blog->status);

        auth()->logout();
        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('How to Prepare for RO Service');

        $this->get('/blog/prepare-for-ro-service')
            ->assertStatus(200)
            ->assertSee('How to Prepare for RO Service')
            ->assertSee('Prepare for RO Service | Aarav Enterprises')
            ->assertSee('Practical checklist before requesting RO water purifier service in Rahatani, Pune.');

        // 4. Unpublish removes public visibility immediately
        $this->actingAs($admin);
        $this->patch(route('admin.blogs.unpublish', $blog->id))->assertRedirect();
        auth()->logout();
        $this->get('/blog/prepare-for-ro-service')->assertStatus(404);

        // 5. Delete cleans up uploaded image
        $storedPath = $blog->featured_image_path;
        $this->actingAs($admin);
        $this->delete(route('admin.blogs.destroy', $blog->id))->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_duplicate_slugs_and_unsafe_uploads_are_rejected(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        Blog::query()->create([
            'title' => 'Existing Article',
            'slug' => 'existing-article',
            'body' => 'Existing body content.',
            'body_html' => '<p>Existing body content.</p>',
            'author_id' => $admin->id,
            'status' => 'draft',
        ]);

        $this->post('/admin/blogs', [
            'title' => 'Another Title',
            'slug' => 'existing-article',
            'body' => 'Body content here.',
            'status' => 'draft',
        ])->assertSessionHasErrors('slug');

        $svgUpload = UploadedFile::fake()->createWithContent('malicious.svg', '<svg><script>alert(1)</script></svg>');
        $this->post('/admin/blogs', [
            'title' => 'SVG Upload Test',
            'slug' => 'svg-upload-test',
            'body' => 'Body content here.',
            'featured_image' => $svgUpload,
            'status' => 'draft',
        ])->assertSessionHasErrors('featured_image');
    }

    public function test_future_dated_articles_are_hidden_publicly_and_slug_changes_create_301_redirects(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $future = Blog::query()->create([
            'title' => 'Scheduled Future Guide',
            'slug' => 'scheduled-future-guide',
            'body' => 'Future content.',
            'body_html' => '<p>Future content.</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->addDays(3),
        ]);

        $published = Blog::query()->create([
            'title' => 'Original Published Guide',
            'slug' => 'original-published-guide',
            'body' => 'Published content.',
            'body_html' => '<p>Published content.</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        // Rename slug of published post
        $this->put("/admin/blogs/{$published->id}", [
            'title' => 'Updated Published Guide',
            'slug' => 'updated-published-guide',
            'body' => 'Updated published content.',
            'status' => 'published',
            'published_at' => $published->published_at->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.blogs.edit', $published->id));

        auth()->logout();

        $this->get('/blog')->assertDontSee($future->title)->assertSee('Updated Published Guide');
        $this->get('/blog/scheduled-future-guide')->assertStatus(404);
        $this->get('/blog/original-published-guide')->assertRedirect('/blog/updated-published-guide')->assertStatus(301);
        $this->get('/blog/updated-published-guide')->assertStatus(200)->assertSee('Updated Published Guide');
    }

    public function test_blog_pagination_works_for_published_articles(): void
    {
        $admin = $this->createAdmin();

        for ($i = 1; $i <= 11; $i++) {
            Blog::query()->create([
                'title' => "Published Guide {$i}",
                'slug' => "published-guide-{$i}",
                'body' => 'Educational content.',
                'body_html' => '<p>Educational content.</p>',
                'author_id' => $admin->id,
                'status' => 'published',
                'published_at' => now()->subMinutes(12 - $i),
            ]);
        }

        $this->get('/blog')->assertStatus(200)->assertSee('Published Guide 11');
        $this->get('/blog?page=2')->assertStatus(200)->assertSee('Published Guide 2');
    }

    public function test_page_seo_management_updates_five_pages_with_noindex_safeguard(): void
    {
        config([
            'seo.indexing_enabled' => true,
            'app.url' => 'https://aarav-enterprises.test',
        ]);

        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->get('/admin/page-seo')
            ->assertStatus(200)
            ->assertSee('Home')
            ->assertSee('About Us')
            ->assertSee('RO Products')
            ->assertSee('RO Services')
            ->assertSee('Blog');

        // Updating home SEO
        $this->put('/admin/page-seo/home', [
            'seo_title' => 'Aarav Enterprises | Trusted RO Sales in Rahatani',
            'meta_description' => 'Custom home meta description managed from the admin panel.',
            'focus_keyword' => 'RO water purifier Rahatani',
            'supporting_keywords_input' => 'RO repair Pune, Aarav Enterprises',
            'canonical_url' => 'https://aaraventerprises.example/custom-home',
            'is_indexable' => '1',
        ])->assertRedirect(route('admin.page-seo.edit', 'home'));

        // Setting noindex without confirmation fails validation
        $this->put('/admin/page-seo/about', [
            'seo_title' => 'About Test',
            'is_indexable' => '0',
        ])->assertSessionHasErrors('confirm_noindex');

        // Setting noindex with explicit confirmation succeeds
        $this->put('/admin/page-seo/about', [
            'seo_title' => 'About Aarav Enterprises Custom',
            'is_indexable' => '0',
            'confirm_noindex' => '1',
        ])->assertRedirect(route('admin.page-seo.edit', 'about'));

        auth()->logout();

        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('<title>Aarav Enterprises | Trusted RO Sales in Rahatani</title>', $homeHtml);
        $this->assertStringContainsString('Custom home meta description managed from the admin panel.', $homeHtml);
        $this->assertStringContainsString('https://aaraventerprises.example/custom-home', $homeHtml);
        $this->assertStringContainsString('<meta name="robots" content="index, follow">', $homeHtml);

        $aboutHtml = $this->get('/about')->assertStatus(200)->getContent();
        $this->assertStringContainsString('<title>About Aarav Enterprises Custom</title>', $aboutHtml);
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $aboutHtml);

        // Unedited pages keep sensible defaults and remain indexable
        $this->get('/services')
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="index, follow">', false);

        $this->assertSame(5, PageSeo::query()->count());
    }

    public function test_dashboard_stats_blog_filters_categories_and_markdown_preview_work(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        // Create category
        $this->post('/admin/categories', [
            'name' => 'RO Buying',
            'description' => 'Guidance for new RO buyers',
        ])->assertRedirect();

        $category = BlogCategory::query()->where('slug', 'ro-buying')->firstOrFail();

        Blog::query()->create([
            'title' => 'Draft Water Tip',
            'slug' => 'draft-water-tip',
            'body' => 'Draft text',
            'body_html' => '<p>Draft text</p>',
            'author_id' => $admin->id,
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        Blog::query()->create([
            'title' => 'Published Water Tip',
            'slug' => 'published-water-tip',
            'body' => 'Published text',
            'body_html' => '<p>Published text</p>',
            'author_id' => $admin->id,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Draft Water Tip')
            ->assertSee('Published Water Tip');

        $this->get('/admin/blogs?status=draft&category=' . $category->id)
            ->assertStatus(200)
            ->assertSee('Draft Water Tip')
            ->assertDontSee('Published Water Tip');

        $previewResponse = $this->postJson('/admin/blogs/preview-markdown', [
            'markdown' => "## Safe Heading\n\n<script>bad()</script>\n\n**Bold**",
        ])->assertStatus(200);

        $previewHtml = (string) $previewResponse->json('html');
        $this->assertStringContainsString('<h2>Safe Heading</h2>', $previewHtml);
        $this->assertStringContainsString('<strong>Bold</strong>', $previewHtml);
        $this->assertStringNotContainsString('<script>', $previewHtml);

        $this->delete("/admin/categories/{$category->id}")->assertRedirect();
        $this->assertDatabaseMissing('blog_categories', ['id' => $category->id]);
    }

    public function test_admin_login_rate_limiting_blocks_repeated_failed_attempts(): void
    {
        $admin = $this->createAdmin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Too many login attempts', $errors[0]);
    }

    public function test_page_seo_seeder_populates_all_five_pages_idempotently_and_preserves_custom_edits(): void
    {
        $this->artisan('seo:populate-pages')->assertExitCode(0);

        $this->assertSame(5, PageSeo::query()->count());

        foreach (array_keys(PageSeo::PAGES) as $pageKey) {
            $record = PageSeo::query()->where('page_key', $pageKey)->firstOrFail();

            $this->assertNotEmpty($record->seo_title);
            $this->assertNotEmpty($record->meta_description);
            $this->assertNotEmpty($record->focus_keyword);
            $this->assertIsArray($record->supporting_keywords);
            $this->assertGreaterThanOrEqual(3, count($record->supporting_keywords));
            $this->assertArrayHasKey($record->search_intent, PageSeo::SEARCH_INTENTS);
            $this->assertSame(0, $record->missingEssentialsCount());

            if ($pageKey === 'blog') {
                $this->assertNull($record->target_location);
            } else {
                $this->assertSame('Rahatani, Pune, Maharashtra', $record->target_location);
            }
        }

        // Custom owner values must never be overwritten on re-seed
        $home = PageSeo::query()->where('page_key', 'home')->firstOrFail();
        $home->update([
            'focus_keyword' => 'Owner Custom Primary Keyword',
            'supporting_keywords' => ['custom supporting phrase'],
        ]);

        $this->seed(PageSeoSeeder::class);

        $home->refresh();
        $this->assertSame('Owner Custom Primary Keyword', $home->focus_keyword);
        $this->assertSame(['custom supporting phrase'], $home->supporting_keywords);
    }

    public function test_admin_page_seo_index_and_editor_persist_keywords_intent_and_location(): void
    {
        $this->seed(PageSeoSeeder::class);

        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->get('/admin/page-seo')
            ->assertStatus(200)
            ->assertSee('RO water purifier sales and service in Rahatani Pune')
            ->assertSee('RO water purifier maintenance tips and guides')
            ->assertSee('Rahatani, Pune, Maharashtra')
            ->assertSee('/products')
            ->assertSee('/services');

        $this->get('/admin/page-seo/products/edit')
            ->assertStatus(200)
            ->assertSee('data-keyword-tags-field', false)
            ->assertSee('RO water purifier sales in Rahatani Pune')
            ->assertSee('buy RO water purifier Pune');

        $this->put('/admin/page-seo/products', [
            'seo_title' => 'RO Water Purifiers in Rahatani Pune | Aarav Enterprises',
            'meta_description' => 'Browse RO water purifier options from Aarav Enterprises in Rahatani, Pune.',
            'focus_keyword' => 'RO water purifier sales Rahatani',
            'supporting_keywords_input' => 'buy RO water purifier Pune, wall mounted RO purifier Rahatani',
            'search_intent' => 'commercial',
            'target_location' => 'Rahatani, Pune',
            'is_indexable' => '1',
        ])->assertRedirect(route('admin.page-seo.edit', 'products'));

        $products = PageSeo::query()->where('page_key', 'products')->firstOrFail();
        $this->assertSame('RO water purifier sales Rahatani', $products->focus_keyword);
        $this->assertSame([
            'buy RO water purifier Pune',
            'wall mounted RO purifier Rahatani',
        ], $products->supporting_keywords);
        $this->assertSame('commercial', $products->search_intent);
        $this->assertSame('Rahatani, Pune', $products->target_location);
    }

    public function test_seeded_six_blogs_with_relatable_images_are_manageable_from_admin_dashboard(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();

        $this->artisan('blogs:seed')->assertExitCode(0);

        // Idempotent second run should not duplicate records
        $this->seed(BlogSeeder::class);

        $blogs = Blog::query()->orderByDesc('published_at')->get();
        $this->assertCount(6, $blogs);
        $this->assertCount(3, BlogCategory::all());

        foreach ($blogs as $blog) {
            $this->assertSame(Blog::STATUS_PUBLISHED, $blog->status);
            $this->assertNotNull($blog->featured_image_path);
            Storage::disk('public')->assertExists($blog->featured_image_path);
            $this->assertNotEmpty($blog->featured_image_alt);
            $this->assertStringNotContainsStringIgnoringCase('demo', $blog->title . ' ' . $blog->excerpt . ' ' . $blog->body);
            $this->assertStringNotContainsStringIgnoringCase('sample', $blog->title . ' ' . $blog->excerpt . ' ' . $blog->body);

            $this->get('/blog/' . $blog->slug)
                ->assertStatus(200)
                ->assertSee($blog->title)
                ->assertSee('/storage/' . $blog->featured_image_path, false);
        }

        // Public /blog listing displays all 6 articles (1 featured + 5 cards)
        $blogIndex = $this->get('/blog')->assertStatus(200);
        foreach ($blogs as $blog) {
            $blogIndex->assertSee($blog->title);
        }

        // Admin can view, edit, unpublish, and manage every seeded blog cleanly
        $this->actingAs($admin);

        $adminList = $this->get('/admin/blogs')->assertStatus(200);
        foreach ($blogs as $blog) {
            $adminList->assertSee($blog->title);
        }

        $firstBlog = $blogs->first();
        $this->get("/admin/blogs/edit/{$firstBlog->id}")
            ->assertStatus(200)
            ->assertSee($firstBlog->title)
            ->assertSee('/storage/' . $firstBlog->featured_image_path, false);

        $this->put("/admin/blogs/{$firstBlog->id}", [
            'title' => 'Updated Servicing Guide Title',
            'slug' => $firstBlog->slug,
            'category_id' => $firstBlog->category_id,
            'excerpt' => $firstBlog->excerpt,
            'body' => $firstBlog->body . "\n\nUpdated paragraph from admin.",
            'featured_image_alt' => $firstBlog->featured_image_alt,
            'author_name' => $firstBlog->author_name,
            'status' => Blog::STATUS_PUBLISHED,
            'is_indexable' => '1',
        ])->assertRedirect();

        $firstBlog->refresh();
        $this->assertSame('Updated Servicing Guide Title', $firstBlog->title);

        $this->patch("/admin/blogs/{$firstBlog->id}/unpublish")->assertRedirect();
        $this->assertSame(Blog::STATUS_DRAFT, $firstBlog->fresh()->status);
    }
}
