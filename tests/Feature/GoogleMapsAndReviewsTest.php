<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\GooglePlaceReviewsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleMapsAndReviewsTest extends TestCase
{
    use RefreshDatabase;

    private string $officialProfileUrl = 'https://www.google.com/maps/place/Aarav+water+purifier+sales+and+services/@18.6727626,73.5452986,107920m/data=!3m1!1e3!4m12!1m2!2m1!1saarav+water+purifier!3m8!1s0x3bc2b994a56cd645:0xa03378e3bea36435!8m2!3d18.608072!4d73.7871603!9m1!1b1!15sChRhYXJhdiB3YXRlciBwdXJpZmllcloWIhRhYXJhdiB3YXRlciBwdXJpZmllcpIBFXdhdGVyX2ZpbHRlcl9zdXBwbGllcuABAA!16s%2Fg%2F11zh5s1f0c?entry=ttu&g_ep=EgoyMDI2MTIwOS4wIKXMDSoASAFQAw%3D%3D';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'seo.indexing_enabled' => true,
            'app.url' => 'https://aarav-enterprises.test',
        ]);
    }

    public function test_map_and_reviews_show_clean_fallbacks_without_keys_and_make_zero_api_calls(): void
    {
        Http::fake();

        config([
            'google.maps.place_id' => null,
            'google.maps.embed_api_key' => null,
            'google.maps.embed_url' => null,
            'google.places.api_key' => null,
            'google.places.reviews_enabled' => false,
        ]);

        $response = $this->get('/')->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('Find Aarav Enterprises', $html);
        $this->assertStringContainsString('Location &amp; Directions', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertStringContainsString('Trusted by Our Customers', $html);
        $this->assertStringContainsString('Read customer reviews directly on Google Maps.', $html);
        $this->assertStringContainsString('Read All Reviews', $html);
        $this->assertStringContainsString('Review Us on Google Maps', $html);
        $this->assertStringContainsString('Siddharth Varpe', $html);
        $this->assertStringContainsString('data-reviews-autoscroll', $html);
        $this->assertStringContainsString('data-reviews-track', $html);
        $this->assertStringContainsString(e($this->officialProfileUrl), $html);
        $this->assertStringContainsString('https://www.google.com/maps/dir/?api=1&amp;destination=18.608072%2C73.7871603', $html);

        // No broken iframe or hardcoded old ratings
        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('4.6 / 5', $html);
        $this->assertStringNotContainsString('10 customer ratings', $html);
        $this->assertStringNotContainsString('AggregateRating', $html);
        $this->assertStringNotContainsString('"@type":"Review"', $html);

        // Calling lazy fragment when disabled must also make zero outbound HTTP calls
        $this->get(route('public.google-reviews.fragment'))
            ->assertStatus(200)
            ->assertSee('Read customer reviews directly on Google Maps.', false);

        Http::assertNothingSent();
    }

    public function test_configured_embed_renders_lazy_iframe_with_security_attributes_and_csp(): void
    {
        config([
            'google.maps.place_id' => 'ChIJ_verified_sample_place_id_12345',
            'google.maps.embed_api_key' => 'AIza_test_embed_key_restricted',
            'google.places.reviews_enabled' => false,
        ]);

        $response = $this->get('/')->assertStatus(200);
        $html = $response->getContent();

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-src 'self' https://www.google.com;", $csp);

        $this->assertStringContainsString('https://www.google.com/maps/embed/v1/place?key=AIza_test_embed_key_restricted&amp;q=place_id%3AChIJ_verified_sample_place_id_12345', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('referrerpolicy="strict-origin-when-cross-origin"', $html);
        $this->assertStringContainsString('allowfullscreen', $html);
        $this->assertStringContainsString('destination_place_id=ChIJ_verified_sample_place_id_12345', $html);
    }

    public function test_keyless_google_embed_url_renders_iframe_when_configured(): void
    {
        config([
            'google.maps.place_id' => null,
            'google.maps.embed_api_key' => null,
            'google.maps.embed_url' => 'https://www.google.com/maps/embed?origin=mfe&pb=!1m12!1m8!1m3!1d3781.2443308729562!2d73.7871603!3d18.608072!3m2!1i1024!2i768!4f13.1!2m1!1sAarav+water+purifier+sales+and+services,+Rahatani,+Pune!6i17',
            'google.places.reviews_enabled' => false,
        ]);

        $html = $this->get('/')->assertStatus(200)->getContent();

        $this->assertStringContainsString('<iframe', $html);
        $this->assertStringContainsString('https://www.google.com/maps/embed?origin=mfe', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('referrerpolicy="strict-origin-when-cross-origin"', $html);
    }

    public function test_live_reviews_are_lazy_loaded_rendered_with_full_attribution_and_never_cached(): void
    {
        $secretKey = 'SECRET_PLACES_API_KEY_DO_NOT_LEAK';
        $placeId = 'ChIJ_verified_sample_place_id_12345';

        config([
            'google.maps.place_id' => $placeId,
            'google.places.api_key' => $secretKey,
            'google.places.reviews_enabled' => true,
        ]);

        Http::fake([
            "https://places.googleapis.com/v1/places/{$placeId}" => Http::response([
                'id' => $placeId,
                'rating' => 4.8,
                'userRatingCount' => 14,
                'reviews' => [
                    [
                        'rating' => 5,
                        'text' => ['text' => 'Prompt purifier inspection in Rahatani.', 'languageCode' => 'en'],
                        'originalText' => ['text' => 'Prompt purifier inspection in Rahatani.', 'languageCode' => 'mr'],
                        'relativePublishTimeDescription' => '2 weeks ago',
                        'publishTime' => '2026-11-25T10:15:00Z',
                        'googleMapsUri' => 'https://www.google.com/maps/reviews/data=!sample1',
                        'authorAttribution' => [
                            'displayName' => 'Rajesh K.',
                            'uri' => 'https://www.google.com/maps/contrib/12345',
                            'photoUri' => 'https://lh3.googleusercontent.com/a/sample-avatar',
                        ],
                    ],
                    ['rating' => 5, 'text' => ['text' => 'Review 2', 'languageCode' => 'en'], 'authorAttribution' => ['displayName' => 'Customer 2']],
                    ['rating' => 4, 'text' => ['text' => 'Review 3', 'languageCode' => 'en'], 'authorAttribution' => ['displayName' => 'Customer 3']],
                    ['rating' => 5, 'text' => ['text' => 'Review 4', 'languageCode' => 'en'], 'authorAttribution' => ['displayName' => 'Customer 4']],
                    ['rating' => 5, 'text' => ['text' => 'Review 5', 'languageCode' => 'en'], 'authorAttribution' => ['displayName' => 'Customer 5']],
                    ['rating' => 5, 'text' => ['text' => 'Review 6 Beyond Cap', 'languageCode' => 'en'], 'authorAttribution' => ['displayName' => 'Customer 6']],
                ],
            ], 200),
        ]);

        // Homepage initial render must NOT block on Places API — emits lazy hook instead
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        Http::assertNothingSent();
        $this->assertStringContainsString('data-google-reviews-url="' . route('public.google-reviews.fragment') . '"', $homeHtml);
        $this->assertStringNotContainsString($secretKey, $homeHtml);

        // Visiting lazy fragment hits official Places API (New) with explicit FieldMask and header key
        $fragmentResponse = $this->get(route('public.google-reviews.fragment'))->assertStatus(200);
        $fragmentResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', (string) $fragmentResponse->headers->get('Cache-Control'));

        Http::assertSent(function (HttpClientRequest $request) use ($secretKey, $placeId): bool {
            return $request->url() === "https://places.googleapis.com/v1/places/{$placeId}"
                && $request->hasHeader('X-Goog-Api-Key', $secretKey)
                && $request->hasHeader('X-Goog-FieldMask', 'id,rating,userRatingCount,reviews');
        });

        $fragmentHtml = $fragmentResponse->getContent();
        $this->assertStringContainsString('4.8', $fragmentHtml);
        $this->assertStringContainsString('14', $fragmentHtml);
        $this->assertStringContainsString('Google customer ratings', $fragmentHtml);
        $this->assertStringContainsString('Prompt purifier inspection in Rahatani.', $fragmentHtml);
        $this->assertStringContainsString('Translated by Google', $fragmentHtml);
        $this->assertStringContainsString('Rajesh K.', $fragmentHtml);
        $this->assertStringContainsString('https://www.google.com/maps/contrib/12345', $fragmentHtml);
        $this->assertStringContainsString('https://lh3.googleusercontent.com/a/sample-avatar', $fragmentHtml);
        $this->assertStringContainsString('https://www.google.com/maps/reviews/data=!sample1', $fragmentHtml);
        $this->assertStringContainsString('Reviews are ordered by relevance as returned by Google', $fragmentHtml);
        $this->assertStringContainsString('Google Maps', $fragmentHtml);
        $this->assertStringContainsString('data-reviews-autoscroll', $fragmentHtml);
        $this->assertStringContainsString('data-reviews-track', $fragmentHtml);
        $this->assertStringNotContainsString('Pause Auto-Scroll', $fragmentHtml);

        // Max 5 reviews enforced
        $this->assertStringContainsString('Customer 5', $fragmentHtml);
        $this->assertStringNotContainsString('Review 6 Beyond Cap', $fragmentHtml);

        // Secret API key never leaks anywhere
        $this->assertStringNotContainsString($secretKey, $fragmentHtml);

        // Verify no review text, author name, or rating is stored in operational status cache
        $cachedStatus = Cache::get(GooglePlaceReviewsService::STATUS_CACHE_KEY);
        $this->assertIsArray($cachedStatus);
        $serialized = json_encode($cachedStatus);
        $this->assertStringNotContainsString('Rajesh K.', (string) $serialized);
        $this->assertStringNotContainsString('Prompt purifier inspection', (string) $serialized);
        $this->assertStringNotContainsString($secretKey, (string) $serialized);
        $this->assertTrue($cachedStatus['ok']);
        $this->assertSame(200, $cachedStatus['http_status']);
    }

    public function test_api_failures_and_malformed_place_id_handle_gracefully_without_exposing_secrets(): void
    {
        $secretKey = 'SECRET_PLACES_KEY_456';

        // Case 1: Malformed Place ID rejected cleanly before any HTTP call
        Http::fake();
        config([
            'google.maps.place_id' => '../../invalid/place?id=1',
            'google.places.api_key' => $secretKey,
            'google.places.reviews_enabled' => true,
        ]);

        $this->get(route('public.google-reviews.fragment'))
            ->assertStatus(200)
            ->assertDontSee($secretKey, false)
            ->assertSee('Read customer reviews directly on Google Maps.', false);
        Http::assertNothingSent();

        // Case 2: Connection exception returns safe visitor fallback
        Http::fake(fn () => throw new ConnectionException('Simulated network timeout'));
        config(['google.maps.place_id' => 'ChIJ_valid_place_id_987654321']);

        $res = $this->get(route('public.google-reviews.fragment'))
            ->assertStatus(200)
            ->assertSee('temporarily unavailable', false);

        $this->assertStringNotContainsString('Simulated network timeout', $res->getContent());
        $this->assertStringNotContainsString($secretKey, $res->getContent());
    }

    public function test_admin_dashboard_shows_google_configuration_status_without_secrets(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        config([
            'google.maps.place_id' => 'ChIJ_verified_sample_place_id_12345',
            'google.maps.embed_api_key' => 'SECRET_EMBED_KEY',
            'google.places.api_key' => 'SECRET_PLACES_KEY',
            'google.places.reviews_enabled' => true,
        ]);

        $diagnostics = app(GooglePlaceReviewsService::class)->adminDiagnostics();
        $this->assertTrue($diagnostics['place_id_configured']);
        $this->assertTrue($diagnostics['embed_configured']);
        $this->assertTrue($diagnostics['places_api_configured']);
        $this->assertTrue($diagnostics['reviews_enabled']);
        $this->assertStringNotContainsString('SECRET_EMBED_KEY', json_encode($diagnostics));
        $this->assertStringNotContainsString('SECRET_PLACES_KEY', json_encode($diagnostics));

        $dashboardHtml = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringNotContainsString('Google Maps &amp; Customer Reviews Integration', $dashboardHtml);
        $this->assertStringNotContainsString('SECRET_EMBED_KEY', $dashboardHtml);
        $this->assertStringNotContainsString('SECRET_PLACES_KEY', $dashboardHtml);
    }
}
