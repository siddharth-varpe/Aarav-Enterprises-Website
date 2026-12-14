<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_brand_logo_and_favicon_files_exist_with_expected_dimensions(): void
    {
        $this->assertFileExists(resource_path('brand/aarav-enterprises-logo-original.png'));

        $expectedPngs = [
            'assets/brand/aarav-enterprises-logo.png' => [168, 240],
            'assets/brand/aarav-enterprises-logo-compact.png' => [98, 140],
            'assets/brand/favicon-16x16.png' => [16, 16],
            'assets/brand/favicon-32x32.png' => [32, 32],
            'assets/brand/favicon-48x48.png' => [48, 48],
            'assets/brand/apple-touch-icon.png' => [180, 180],
        ];

        foreach ($expectedPngs as $relativePath => [$expectedW, $expectedH]) {
            $fullPath = public_path($relativePath);
            $this->assertFileExists($fullPath);

            $info = getimagesize($fullPath);
            $this->assertNotFalse($info, "Invalid image: {$relativePath}");
            $this->assertSame($expectedW, $info[0], "Width mismatch on {$relativePath}");
            $this->assertSame($expectedH, $info[1], "Height mismatch on {$relativePath}");
            $this->assertSame('image/png', $info['mime']);
        }

        $this->assertFileExists(public_path('assets/brand/favicon.ico'));
        $this->assertGreaterThan(0, filesize(public_path('assets/brand/favicon.ico')));
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
    }

    public function test_public_pages_admin_and_error_views_render_official_logo_and_favicons(): void
    {
        $v = config('business.assets.favicon_version');

        foreach (['/', '/about', '/products', '/services', '/blog', '/admin/login'] as $uri) {
            $html = $this->get($uri)->assertStatus(200)->getContent();

            $this->assertStringContainsString('assets/brand/aarav-enterprises-logo', $html);
            $this->assertStringContainsString("assets/brand/favicon.ico?v={$v}", $html);
            $this->assertStringContainsString("assets/brand/favicon-16x16.png?v={$v}", $html);
            $this->assertStringContainsString("assets/brand/favicon-32x32.png?v={$v}", $html);
            $this->assertStringContainsString("assets/brand/favicon-48x48.png?v={$v}", $html);
            $this->assertStringContainsString("assets/brand/apple-touch-icon.png?v={$v}", $html);
            $this->assertStringNotContainsString('brand-mark__emblem', $html);
        }

        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $dashboardHtml = $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->getContent();
        $this->assertStringContainsString('assets/brand/aarav-enterprises-logo-compact.png', $dashboardHtml);
        $this->assertStringContainsString("assets/brand/favicon-32x32.png?v={$v}", $dashboardHtml);

        $errorHtml = view('errors.404')->render();
        $this->assertStringContainsString('assets/brand/aarav-enterprises-logo-compact.png', $errorHtml);
        $this->assertStringContainsString("assets/brand/favicon.ico?v={$v}", $errorHtml);
    }

    public function test_json_ld_organization_includes_official_logo_url(): void
    {
        config(['seo.indexing_enabled' => true, 'app.url' => 'https://aarav-enterprises.test']);

        $html = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('assets/brand/aarav-enterprises-logo.png', $html);
    }
}
