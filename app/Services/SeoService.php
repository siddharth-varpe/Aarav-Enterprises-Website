<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\PageSeo;
use App\Support\SafeDb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SeoService
{
    public const SITEMAP_CACHE_KEY = 'aarav.seo.sitemap.entries';

    public function isIndexingEnabled(): bool
    {
        return (bool) config('seo.indexing_enabled', false);
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('app.url', ''), '/');
    }

    public function isLocalHost(?string $url = null): bool
    {
        $target = $url ?? $this->baseUrl();
        $host = strtolower((string) parse_url($target, PHP_URL_HOST));

        if ($host === '') {
            return true;
        }

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.local');
    }

    public function canEmitProductionSignals(): bool
    {
        return $this->isIndexingEnabled() && ! $this->isLocalHost();
    }

    /**
     * Build a normalized canonical URL from configured APP_URL.
     * Returns null when indexing is disabled or running on a local/placeholder host.
     */
    public function canonicalForPath(string $path, ?Request $request = null, bool $allowPagination = false): ?string
    {
        if (! $this->canEmitProductionSignals()) {
            return null;
        }

        $base = $this->baseUrl();
        $normalizedPath = '/' . ltrim($path, '/');

        if ($normalizedPath !== '/') {
            $normalizedPath = config('seo.trailing_slash')
                ? rtrim($normalizedPath, '/') . '/'
                : rtrim($normalizedPath, '/');
        }

        $url = $base . $normalizedPath;

        if ($allowPagination && $request) {
            $page = (int) $request->query('page', 1);
            if ($page > 1) {
                $url .= '?page=' . $page;
            }
        }

        return $url;
    }

    /**
     * Resolve complete server-rendered metadata for one of the five primary pages.
     *
     * @return array<string, mixed>
     */
    public function resolvePageMetadata(string $pageKey, ?PageSeo $pageSeo = null, ?Request $request = null): array
    {
        $defaults = config("seo.defaults.{$pageKey}", []);
        $businessName = config('business.name', 'Aarav Enterprises');

        $defaultTitle = $defaults['title'] ?? $businessName;
        $defaultDescription = $defaults['description'] ?? ($businessName . ' - ' . config('business.category') . ' in Rahatani, Pune.');

        $title = ($pageSeo && ! empty($pageSeo->seo_title)) ? $pageSeo->seo_title : $defaultTitle;
        $description = ($pageSeo && ! empty($pageSeo->meta_description)) ? $pageSeo->meta_description : $defaultDescription;

        $path = match ($pageKey) {
            'home' => '/',
            'about' => '/about',
            'products' => '/products',
            'services' => '/services',
            'blog' => '/blog',
            default => '/',
        };

        $canonical = null;
        if ($this->canEmitProductionSignals()) {
            if ($pageSeo && ! empty($pageSeo->canonical_url)) {
                $canonical = $pageSeo->canonical_url;
            } else {
                $canonical = $this->canonicalForPath($path, $request, allowPagination: $pageKey === 'blog');
            }
        }

        $robots = $this->resolveRobotsDirective(
            entityIndexable: $pageSeo ? (bool) $pageSeo->is_indexable : true,
            isPreview: false
        );

        $ogImage = ($pageSeo && $pageSeo->ogImageUrl())
            ? $pageSeo->ogImageUrl()
            : config('business.assets.default_og_image');

        return [
            'raw_title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_type' => 'website',
            'entity_url' => $canonical ?? ($this->baseUrl() . ($path === '/' ? '/' : $path)),
        ];
    }

    /**
     * Resolve complete server-rendered metadata for an individual blog article.
     *
     * @return array<string, mixed>
     */
    public function resolveBlogMetadata(Blog $blog, bool $isPreview = false): array
    {
        $businessName = config('business.name', 'Aarav Enterprises');
        $title = ! empty($blog->seo_title)
            ? $blog->seo_title
            : "{$blog->title} | {$businessName}";

        $description = $blog->resolvedMetaDescription()
            ?: ($blog->title . ' - ' . config('seo.defaults.blog.description'));

        $robots = $this->resolveRobotsDirective(
            entityIndexable: $blog->isPublished() && (bool) $blog->is_indexable,
            isPreview: $isPreview
        );

        $canonical = null;
        if (! $isPreview && $this->canEmitProductionSignals()) {
            $canonical = ! empty($blog->canonical_url)
                ? $blog->canonical_url
                : $this->canonicalForPath('/blog/' . $blog->slug);
        }

        return [
            'raw_title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $blog->ogImageUrl(),
            'og_type' => 'article',
            'entity_url' => $canonical ?? ($this->baseUrl() . '/blog/' . $blog->slug),
        ];
    }

    public function resolveRobotsDirective(bool $entityIndexable, bool $isPreview = false): string
    {
        if ($isPreview || ! $this->isIndexingEnabled()) {
            return 'noindex, nofollow';
        }

        return $entityIndexable ? 'index, follow' : 'noindex, follow';
    }

    /**
     * Return eligible canonical sitemap URL entries.
     * Empty when indexing is disabled or APP_URL points to a local/placeholder host.
     *
     * @return array<int, array{loc: string, lastmod: ?string}>
     */
    public function getSitemapEntries(): array
    {
        if (! $this->canEmitProductionSignals()) {
            return [];
        }

        return Cache::remember(self::SITEMAP_CACHE_KEY, now()->addHours(6), function (): array {
            return SafeDb::run(function (): array {
                $entries = [];
                $pageSeos = PageSeo::query()->get()->keyBy('page_key');

                $primaryRoutes = [
                    'home' => '/',
                    'about' => '/about',
                    'products' => '/products',
                    'services' => '/services',
                    'blog' => '/blog',
                ];

                $latestPublishedBlogUpdate = Blog::query()
                    ->published()
                    ->where('is_indexable', true)
                    ->max('updated_at');

                foreach ($primaryRoutes as $key => $path) {
                    /** @var PageSeo|null $pageSeo */
                    $pageSeo = $pageSeos->get($key);

                    if ($pageSeo && $pageSeo->is_indexable === false) {
                        continue;
                    }

                    $expectedCanonical = $this->canonicalForPath($path);
                    if (! $expectedCanonical) {
                        continue;
                    }

                    // Exclude URLs overridden to point elsewhere
                    if ($pageSeo && ! empty($pageSeo->canonical_url) && rtrim($pageSeo->canonical_url, '/') !== rtrim($expectedCanonical, '/')) {
                        continue;
                    }

                    $lastmod = $pageSeo?->updated_at?->tz('Asia/Kolkata')->toAtomString();
                    if ($key === 'blog' && $latestPublishedBlogUpdate) {
                        $blogMax = \Illuminate\Support\Carbon::parse($latestPublishedBlogUpdate)->tz('Asia/Kolkata');
                        if (! $pageSeo?->updated_at || $blogMax->greaterThan($pageSeo->updated_at)) {
                            $lastmod = $blogMax->toAtomString();
                        }
                    }

                    $entries[] = [
                        'loc' => $expectedCanonical,
                        'lastmod' => $lastmod,
                    ];
                }

                $blogs = Blog::query()
                    ->published()
                    ->where('is_indexable', true)
                    ->orderByDesc('published_at')
                    ->get(['id', 'slug', 'canonical_url', 'updated_at', 'published_at']);

                foreach ($blogs as $blog) {
                    $expectedCanonical = $this->canonicalForPath('/blog/' . $blog->slug);
                    if (! $expectedCanonical) {
                        continue;
                    }

                    if (! empty($blog->canonical_url) && rtrim($blog->canonical_url, '/') !== rtrim($expectedCanonical, '/')) {
                        continue;
                    }

                    $modified = $blog->updated_at ?? $blog->published_at;

                    $entries[] = [
                        'loc' => $expectedCanonical,
                        'lastmod' => $modified?->tz('Asia/Kolkata')->toAtomString(),
                    ];
                }

                return $entries;
            }, []);
        });
    }

    public static function clearSitemapCache(): void
    {
        Cache::forget(self::SITEMAP_CACHE_KEY);
    }
}
