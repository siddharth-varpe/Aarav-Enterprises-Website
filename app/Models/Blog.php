<?php

namespace App\Models;

use App\Services\SeoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected static function booted(): void
    {
        static::saved(fn () => SeoService::clearSitemapCache());
        static::deleted(fn () => SeoService::clearSitemapCache());
    }

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'body_html',
        'featured_image_path',
        'featured_image_alt',
        'category_id',
        'author_id',
        'author_name',
        'status',
        'is_featured',
        'published_at',
        'seo_title',
        'meta_description',
        'focus_keyword',
        'supporting_keywords',
        'canonical_url',
        'og_image_path',
        'is_indexable',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_indexable' => 'boolean',
            'published_at' => 'datetime',
            'supporting_keywords' => 'array',
        ];
    }

    /**
     * @return BelongsTo<BlogCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return HasMany<BlogSlugRedirect, $this>
     */
    public function slugRedirects(): HasMany
    {
        return $this->hasMany(BlogSlugRedirect::class);
    }

    /**
     * Scope query to publicly visible published articles (excluding drafts and future-dated posts).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(now());
    }

    public static function resolvePublicPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $trimmed = ltrim($path, '/');
        if (str_starts_with($trimmed, 'assets/')) {
            return $trimmed;
        }

        if (Storage::disk('public')->exists($trimmed) || is_file(public_path('storage/' . $trimmed))) {
            return 'storage/' . $trimmed;
        }

        $staticBlogPath = 'assets/images/blogs/' . basename($trimmed);
        if (is_file(public_path($staticBlogPath))) {
            return $staticBlogPath;
        }

        return 'storage/' . $trimmed;
    }

    public function featuredImageUrl(): ?string
    {
        $resolved = self::resolvePublicPath($this->featured_image_path);

        return $resolved ? asset($resolved) : null;
    }

    public function ogImageUrl(): ?string
    {
        $resolved = self::resolvePublicPath($this->og_image_path ?: $this->featured_image_path);

        return $resolved ? asset($resolved) : null;
    }

    public function resolvedAuthorName(): string
    {
        return $this->author_name ?: ($this->author?->name ?? config('business.name'));
    }

    public function resolvedSeoTitle(): string
    {
        return $this->seo_title ?: $this->title;
    }

    public function resolvedMetaDescription(): ?string
    {
        return $this->meta_description ?: $this->excerpt;
    }

    public function resolvedCanonicalUrl(): string
    {
        return $this->canonical_url ?: route('public.blog.show', ['slug' => $this->slug]);
    }

    /**
     * Transform model for Phase 2 reusable blog templates without exposing internal DB metadata.
     *
     * @return array<string, mixed>
     */
    public function toPublicViewData(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'body' => $this->body_html,
            'featured_image' => self::resolvePublicPath($this->featured_image_path),
            'image_alt' => $this->featured_image_alt ?: $this->title,
            'category' => $this->category?->name,
            'author' => $this->resolvedAuthorName(),
            'published_at' => $this->published_at?->toDateString(),
            'published_display' => $this->published_at?->format('d M Y'),
            'updated_at' => $this->updated_at?->toDateString(),
            'updated_display' => $this->updated_at?->format('d M Y'),
            'seo_title' => $this->seo_title,
            'meta_description' => $this->resolvedMetaDescription(),
            'canonical_url' => $this->resolvedCanonicalUrl(),
            'og_image' => $this->ogImageUrl(),
            'is_indexable' => (bool) $this->is_indexable,
        ];
    }
}
