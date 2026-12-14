<?php

namespace App\Services;

use App\Models\Blog;

class StructuredDataService
{
    public function __construct(
        private readonly SeoService $seoService,
    ) {}

    /**
     * Build clean JSON-LD graph for a public page or published blog article.
     *
     * @param  array<string, mixed>  $seo
     * @param  array<int, array{label: string, url?: string|null}>  $breadcrumbs
     * @return array<string, mixed>
     */
    public function buildGraph(
        array $seo,
        array $breadcrumbs = [],
        ?Blog $blog = null,
        bool $isPreview = false,
    ): array {
        $baseUrl = $this->seoService->baseUrl() ?: url('/');
        $orgId = $baseUrl . '#organization';
        $websiteId = $baseUrl . '#website';
        $pageUrl = $seo['entity_url'] ?? $baseUrl;
        $webpageId = rtrim($pageUrl, '/') . '#webpage';

        $graph = [];

        $graph[] = $this->buildBusinessEntity($baseUrl, $orgId);

        $graph[] = [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $baseUrl . '/',
            'name' => config('business.name', 'Aarav Enterprises'),
            'publisher' => ['@id' => $orgId],
        ];

        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $webpageId,
            'url' => $pageUrl,
            'name' => $seo['raw_title'] ?? config('business.name', 'Aarav Enterprises'),
            'description' => $seo['description'] ?? null,
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $orgId],
        ];

        if (count($breadcrumbs) > 0) {
            $itemList = [];
            foreach ($breadcrumbs as $index => $crumb) {
                $entry = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['label'],
                ];

                if (! empty($crumb['url'])) {
                    $entry['item'] = $crumb['url'];
                } elseif ($index === count($breadcrumbs) - 1) {
                    $entry['item'] = $pageUrl;
                }

                $itemList[] = $entry;
            }

            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $itemList,
            ];
        }

        if ($blog && $blog->isPublished() && ! $isPreview) {
            $graph[] = $this->buildBlogPosting($blog, $seo, $pageUrl, $webpageId, $orgId);
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => array_map(fn (array $item) => array_filter($item, fn ($v) => $v !== null), $graph),
        ];
    }

    /**
     * Build verified Organization or LocalBusiness entity.
     * Never exposes unverified storefront addresses, coordinates, hours, Maps alternateName, or self-serving ratings.
     *
     * @return array<string, mixed>
     */
    private function buildBusinessEntity(string $baseUrl, string $orgId): array
    {
        $businessName = config('business.name', 'Aarav Enterprises');
        $localBusinessVerified = (bool) config('business.schema.local_business_verified', false);
        $operatingModel = (string) config('business.schema.operating_model', 'unverified');
        $isCustomerFacingStorefront = $localBusinessVerified && in_array($operatingModel, ['storefront', 'hybrid'], true);

        $entity = [
            '@type' => $isCustomerFacingStorefront ? 'LocalBusiness' : 'Organization',
            '@id' => $orgId,
            'name' => $businessName,
            'url' => $baseUrl . '/',
            'telephone' => '+919730602146',
            'email' => config('business.contact.email'),
        ];

        $logoLight = config('business.assets.logo_light');
        if (! empty($logoLight)) {
            $entity['logo'] = asset($logoLight);
        }

        if ($isCustomerFacingStorefront) {
            $address = config('business.address');
            $entity['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => trim($address['line_1'] . ', ' . $address['line_2']),
                'addressLocality' => $address['city'],
                'addressRegion' => $address['state'],
                'postalCode' => $address['postal_code'],
                'addressCountry' => $address['country_code'] ?? 'IN',
            ];

            $lat = config('business.pending.coordinates.latitude');
            $lng = config('business.pending.coordinates.longitude');
            if ($lat !== null && $lng !== null) {
                $entity['geo'] = [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $lat,
                    'longitude' => $lng,
                ];
            }
        } else {
            $areas = array_values(array_unique(array_merge(
                ['Rahatani, Pune, Maharashtra'],
                config('business.pending.nearby_service_areas', [])
            )));

            $entity['areaServed'] = array_map(
                fn (string $area) => ['@type' => 'Place', 'name' => $area],
                $areas
            );
        }

        return $entity;
    }

    /**
     * @param  array<string, mixed>  $seo
     * @return array<string, mixed>
     */
    private function buildBlogPosting(
        Blog $blog,
        array $seo,
        string $pageUrl,
        string $webpageId,
        string $orgId,
    ): array {
        $authorName = $blog->resolvedAuthorName();
        $businessName = config('business.name', 'Aarav Enterprises');

        $authorSchema = strcasecmp($authorName, $businessName) === 0
            ? ['@type' => 'Organization', '@id' => $orgId, 'name' => $businessName]
            : ['@type' => 'Person', 'name' => $authorName];

        $posting = [
            '@type' => 'BlogPosting',
            '@id' => rtrim($pageUrl, '/') . '#article',
            'mainEntityOfPage' => ['@id' => $webpageId],
            'headline' => $blog->title,
            'description' => $seo['description'] ?? $blog->resolvedMetaDescription(),
            'url' => $pageUrl,
            'datePublished' => $blog->published_at?->tz('Asia/Kolkata')->toAtomString(),
            'dateModified' => ($blog->updated_at ?? $blog->published_at)?->tz('Asia/Kolkata')->toAtomString(),
            'author' => $authorSchema,
            'publisher' => ['@id' => $orgId],
        ];

        $articleImage = $blog->ogImageUrl();
        if (! empty($articleImage)) {
            $posting['image'] = [$articleImage];
        }

        return array_filter($posting, fn ($v) => $v !== null);
    }
}
