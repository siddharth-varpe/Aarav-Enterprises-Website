<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

class VerifyGooglePlaceId extends Command
{
    protected $signature = 'google:verify-place';

    protected $description = 'Look up and verify the official Google Places API Place ID for Aarav water purifier sales and services';

    public function handle(): int
    {
        $apiKey = trim((string) config('google.places.api_key', ''));
        if ($apiKey === '') {
            $this->error('GOOGLE_PLACES_API_KEY is not configured in .env. Set a restricted server-side Places API key first.');

            return self::FAILURE;
        }

        $targetLat = (float) config('google.maps.coordinates.latitude', 18.608072);
        $targetLng = (float) config('google.maps.coordinates.longitude', 73.7871603);
        $listingName = (string) config('google.maps.listing_name', 'Aarav water purifier sales and services');

        $this->info("Querying Google Places API (New) Text Search near {$targetLat}, {$targetLng}...");

        try {
            $response = Http::withHeaders([
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => 'places.id,places.displayName,places.location,places.formattedAddress,places.googleMapsUri',
                'Accept' => 'application/json',
            ])
                ->timeout(6)
                ->post('https://places.googleapis.com/v1/places:searchText', [
                    'textQuery' => "{$listingName}, Rahatani, Pune",
                    'locationBias' => [
                        'circle' => [
                            'center' => [
                                'latitude' => $targetLat,
                                'longitude' => $targetLng,
                            ],
                            'radius' => 1000.0,
                        ],
                    ],
                    'maxResultCount' => 5,
                ]);
        } catch (Throwable $exception) {
            $this->error('Failed to reach Google Places API: ' . $exception::class);

            return self::FAILURE;
        }

        if (! $response->successful()) {
            $this->error("Google Places API returned HTTP {$response->status()}. Check API enablement and billing in Google Cloud.");

            return self::FAILURE;
        }

        $places = $response->json('places');
        if (! is_array($places) || count($places) === 0) {
            $this->warn('No matching Google Place records returned near those coordinates.');

            return self::FAILURE;
        }

        foreach ($places as $place) {
            if (! is_array($place)) {
                continue;
            }

            $id = (string) ($place['id'] ?? '');
            $name = (string) ($place['displayName']['text'] ?? '');
            $address = (string) ($place['formattedAddress'] ?? '');
            $lat = isset($place['location']['latitude']) ? (float) $place['location']['latitude'] : null;
            $lng = isset($place['location']['longitude']) ? (float) $place['location']['longitude'] : null;
            $distanceMeters = ($lat !== null && $lng !== null)
                ? round($this->haversineMeters($targetLat, $targetLng, $lat, $lng))
                : null;

            $this->line('');
            $this->line("Candidate: {$name}");
            $this->line("Place ID : {$id}");
            $this->line("Address  : {$address}");
            if ($distanceMeters !== null) {
                $this->line("Distance : ~{$distanceMeters}m from supplied listing coordinates");
            }
        }

        $this->line('');
        $this->info('Verify the candidate matches "Aarav water purifier sales and services" and set GOOGLE_MAPS_PLACE_ID=<Place ID> in .env.');

        return self::SUCCESS;
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * $earthRadius * asin(min(1.0, sqrt($a)));
    }
}
