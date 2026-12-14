<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GooglePlaceReviewsService
{
    public const STATUS_CACHE_KEY = 'google_places.operational_status';

    private const FIELD_MASK = 'id,rating,userRatingCount,reviews';

    public function hasValidPlaceId(): bool
    {
        $placeId = $this->placeId();

        return $placeId !== null && (bool) preg_match('/^[A-Za-z0-9_-]{10,200}$/', $placeId);
    }

    public function placeId(): ?string
    {
        $raw = config('google.maps.place_id');

        return is_string($raw) && trim($raw) !== '' ? trim($raw) : null;
    }

    public function isEmbedConfigured(): bool
    {
        $embedKey = config('google.maps.embed_api_key');

        return $this->hasValidPlaceId() && is_string($embedKey) && trim($embedKey) !== '';
    }

    public function isReviewsEnabled(): bool
    {
        return (bool) config('google.places.reviews_enabled', false);
    }

    public function isPlacesApiConfigured(): bool
    {
        $apiKey = config('google.places.api_key');

        return $this->hasValidPlaceId() && is_string($apiKey) && trim($apiKey) !== '';
    }

    public function canAttemptLiveFetch(): bool
    {
        return $this->isReviewsEnabled() && $this->isPlacesApiConfigured();
    }

    public function embedIframeUrl(): ?string
    {
        if ($this->isEmbedConfigured()) {
            $key = trim((string) config('google.maps.embed_api_key'));
            $placeId = (string) $this->placeId();

            return 'https://www.google.com/maps/embed/v1/place?key='
                . rawurlencode($key)
                . '&q='
                . rawurlencode('place_id:' . $placeId);
        }

        $configuredEmbed = config('google.maps.embed_url');
        if (is_string($configuredEmbed)) {
            $trimmed = trim($configuredEmbed);
            if ($trimmed !== '' && str_starts_with($trimmed, 'https://www.google.com/maps/embed')) {
                return $trimmed;
            }
        }

        return null;
    }

    public function profileUrl(): string
    {
        return (string) config('google.maps.profile_url');
    }

    public function directionsUrl(): string
    {
        $base = rtrim((string) config('google.maps.directions_base_url', 'https://www.google.com/maps/dir/?api=1'), '&');
        $lat = config('google.maps.coordinates.latitude', 18.608072);
        $lng = config('google.maps.coordinates.longitude', 73.7871603);

        $url = $base . '&destination=' . rawurlencode("{$lat},{$lng}");

        if ($this->hasValidPlaceId()) {
            $url .= '&destination_place_id=' . rawurlencode((string) $this->placeId());
        }

        return $url;
    }

    /**
     * Operational diagnostics for admin visibility. Never returns API keys or review content.
     *
     * @return array<string, mixed>
     */
    public function adminDiagnostics(): array
    {
        $lastStatus = Cache::get(self::STATUS_CACHE_KEY);

        return [
            'place_id_configured' => $this->hasValidPlaceId(),
            'embed_configured' => $this->isEmbedConfigured(),
            'places_api_configured' => $this->isPlacesApiConfigured(),
            'reviews_enabled' => $this->isReviewsEnabled(),
            'last_status' => is_array($lastStatus) ? $lastStatus : null,
        ];
    }

    /**
     * Fetch fresh rating and up to five reviews directly from Google Places API (New).
     * Never stores or caches review content, author details, or rating data.
     *
     * @return array<string, mixed>
     */
    public function fetchReviews(): array
    {
        $fallback = [
            'state' => 'disabled',
            'rating' => null,
            'user_rating_count' => null,
            'reviews' => [],
            'profile_url' => $this->profileUrl(),
            'write_review_url' => $this->profileUrl(),
        ];

        if (! $this->isReviewsEnabled()) {
            return $fallback;
        }

        if (! $this->isPlacesApiConfigured()) {
            return array_merge($fallback, ['state' => 'unconfigured']);
        }

        $placeId = (string) $this->placeId();
        $apiKey = trim((string) config('google.places.api_key'));
        $endpoint = rtrim((string) config('google.places.endpoint_base', 'https://places.googleapis.com/v1/places'), '/')
            . '/'
            . rawurlencode($placeId);

        $timeout = max(1, (int) config('google.places.timeout_seconds', 4));

        try {
            $response = Http::withHeaders([
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => self::FIELD_MASK,
                'Accept' => 'application/json',
            ])
                ->connectTimeout(min(3, $timeout))
                ->timeout($timeout)
                ->retry(1, 150, fn (Throwable $exception): bool => $exception instanceof ConnectionException, throw: false)
                ->get($endpoint);
        } catch (Throwable $exception) {
            Log::warning('Google Places API request exception.', [
                'exception' => $exception::class,
            ]);
            $this->recordOperationalStatus(false, null, 'connection_exception');

            return array_merge($fallback, ['state' => 'unavailable']);
        }

        if (! $response->successful()) {
            Log::warning('Google Places API returned unsuccessful status.', [
                'http_status' => $response->status(),
            ]);
            $this->recordOperationalStatus(false, $response->status(), 'http_error');

            return array_merge($fallback, ['state' => 'unavailable']);
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            $this->recordOperationalStatus(false, $response->status(), 'invalid_json');

            return array_merge($fallback, ['state' => 'unavailable']);
        }

        $this->recordOperationalStatus(true, $response->status(), null);

        $rating = isset($payload['rating']) && is_numeric($payload['rating'])
            ? round((float) $payload['rating'], 1)
            : null;
        $userRatingCount = isset($payload['userRatingCount']) && is_numeric($payload['userRatingCount'])
            ? (int) $payload['userRatingCount']
            : null;

        $maxReviews = max(1, min(5, (int) config('google.places.max_reviews', 5)));
        $rawReviews = is_array($payload['reviews'] ?? null) ? array_slice($payload['reviews'], 0, $maxReviews) : [];

        $reviews = [];
        foreach ($rawReviews as $item) {
            if (! is_array($item)) {
                continue;
            }
            $transformed = $this->transformReview($item);
            if ($transformed !== null) {
                $reviews[] = $transformed;
            }
        }

        $hasData = count($reviews) > 0 || $rating !== null || ($userRatingCount !== null && $userRatingCount > 0);

        return [
            'state' => $hasData ? 'ready' : 'empty',
            'rating' => $rating,
            'user_rating_count' => $userRatingCount,
            'reviews' => $reviews,
            'profile_url' => $this->profileUrl(),
            'write_review_url' => $this->profileUrl(),
        ];
    }

    /**
     * Transform a single Places API (New) review object without altering or fabricating fields.
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>|null
     */
    private function transformReview(array $item): ?array
    {
        $author = is_array($item['authorAttribution'] ?? null) ? $item['authorAttribution'] : [];

        $authorName = isset($author['displayName']) && is_string($author['displayName']) && trim($author['displayName']) !== ''
            ? trim($author['displayName'])
            : null;

        $authorUri = $this->sanitizeHttpsUrl($author['uri'] ?? null);
        $authorPhotoUrl = $this->sanitizeHttpsUrl($author['photoUri'] ?? null);

        $textBlock = is_array($item['text'] ?? null) ? $item['text'] : [];
        $origBlock = is_array($item['originalText'] ?? null) ? $item['originalText'] : [];

        $text = isset($textBlock['text']) && is_string($textBlock['text']) && trim($textBlock['text']) !== ''
            ? $textBlock['text']
            : (isset($origBlock['text']) && is_string($origBlock['text']) && trim($origBlock['text']) !== '' ? $origBlock['text'] : null);

        $textLang = isset($textBlock['languageCode']) && is_string($textBlock['languageCode']) ? $textBlock['languageCode'] : null;
        $origLang = isset($origBlock['languageCode']) && is_string($origBlock['languageCode']) ? $origBlock['languageCode'] : null;
        $isTranslated = $textLang !== null && $origLang !== null && $textLang !== $origLang;

        $rating = isset($item['rating']) && is_numeric($item['rating'])
            ? max(1, min(5, (int) round((float) $item['rating'])))
            : null;

        $relativeTime = isset($item['relativePublishTimeDescription']) && is_string($item['relativePublishTimeDescription'])
            ? trim($item['relativePublishTimeDescription'])
            : null;

        $publishTimeIso = isset($item['publishTime']) && is_string($item['publishTime']) ? trim($item['publishTime']) : null;
        $publishDateLabel = null;
        if ($publishTimeIso) {
            try {
                $publishDateLabel = CarbonImmutable::parse($publishTimeIso)->format('M Y');
            } catch (Throwable) {
                $publishDateLabel = null;
            }
        }

        $sourceReviewUri = $this->sanitizeHttpsUrl($item['googleMapsUri'] ?? null);

        if ($authorName === null && $text === null && $rating === null) {
            return null;
        }

        return [
            'author_name' => $authorName,
            'author_uri' => $authorUri,
            'author_photo_url' => $authorPhotoUrl,
            'rating' => $rating,
            'text' => $text,
            'is_translated' => $isTranslated,
            'original_language' => $origLang,
            'relative_time' => $relativeTime,
            'publish_time_iso' => $publishTimeIso,
            'publish_date_label' => $publishDateLabel,
            'source_uri' => $sourceReviewUri,
        ];
    }

    private function sanitizeHttpsUrl(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || ! str_starts_with(strtolower($trimmed), 'https://')) {
            return null;
        }

        return filter_var($trimmed, FILTER_VALIDATE_URL) ? $trimmed : null;
    }

    private function recordOperationalStatus(bool $ok, ?int $httpStatus, ?string $errorCode): void
    {
        Cache::put(self::STATUS_CACHE_KEY, [
            'ok' => $ok,
            'http_status' => $httpStatus,
            'error_code' => $errorCode,
            'checked_at' => now()->toIso8601String(),
        ], now()->addDays(7));
    }
}
