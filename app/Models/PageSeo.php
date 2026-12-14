<?php

namespace App\Models;

use App\Services\SeoService;
use App\Support\SafeDb;
use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    public const PAGES = [
        'home' => 'Home',
        'about' => 'About Us',
        'products' => 'RO Products',
        'services' => 'RO Services',
        'blog' => 'Blog',
    ];

    public const ROUTE_PATHS = [
        'home' => '/',
        'about' => '/about',
        'products' => '/products',
        'services' => '/services',
        'blog' => '/blog',
    ];

    public const SEARCH_INTENTS = [
        'local' => 'Local & Commercial Discovery',
        'navigational' => 'Navigational (Brand & Local Trust)',
        'commercial' => 'Commercial Investigation',
        'transactional' => 'Transactional / Service Enquiry',
        'informational' => 'Informational (Guides & Tips)',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => SeoService::clearSitemapCache());
        static::deleted(fn () => SeoService::clearSitemapCache());
    }

    protected $fillable = [
        'page_key',
        'page_label',
        'seo_title',
        'meta_description',
        'focus_keyword',
        'supporting_keywords',
        'search_intent',
        'target_location',
        'canonical_url',
        'is_indexable',
        'og_image_path',
    ];

    protected function casts(): array
    {
        return [
            'is_indexable' => 'boolean',
            'supporting_keywords' => 'array',
        ];
    }

    /**
     * Ensure all five primary public page SEO rows exist without duplicating or resetting data.
     */
    public static function ensureDefaultsExist(): void
    {
        foreach (self::PAGES as $key => $label) {
            self::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label' => $label,
                    'is_indexable' => true,
                ]
            );
        }
    }

    public static function forPage(string $pageKey): ?self
    {
        return SafeDb::run(fn () => self::where('page_key', $pageKey)->first());
    }

    public function ogImageUrl(): ?string
    {
        if (! $this->og_image_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->og_image_path, '/'));
    }

    public function routePath(): string
    {
        return self::ROUTE_PATHS[$this->page_key] ?? '/';
    }

    public function searchIntentLabel(): ?string
    {
        if (! $this->search_intent) {
            return null;
        }

        return self::SEARCH_INTENTS[$this->search_intent] ?? ucfirst($this->search_intent);
    }

    /**
     * @return array<string, bool>
     */
    public function completionChecklist(): array
    {
        return [
            'seo_title' => filled($this->seo_title),
            'meta_description' => filled($this->meta_description),
            'focus_keyword' => filled($this->focus_keyword),
            'supporting_keywords' => ! empty($this->supporting_keywords),
            'search_intent' => filled($this->search_intent),
        ];
    }

    public function missingEssentialsCount(): int
    {
        $missing = 0;

        if (! $this->seo_title) {
            $missing++;
        }

        if (! $this->meta_description) {
            $missing++;
        }

        if (! $this->focus_keyword) {
            $missing++;
        }

        if (empty($this->supporting_keywords)) {
            $missing++;
        }

        return $missing;
    }
}
