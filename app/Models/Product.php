<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const PRICE_SHOW = 'show';

    public const PRICE_CONTACT = 'contact';

    public const PRICE_HIDE = 'hide';

    public const AVAIL_AVAILABLE = 'available';

    public const AVAIL_OUT_OF_STOCK = 'out_of_stock';

    public const AVAIL_ENQUIRE = 'enquire';

    public const DEMO_CATALOGUE_DISCLAIMER = 'Illustrative catalogue item. Actual product models, specifications and availability must be confirmed with Aarav Enterprises.';

    protected $fillable = [
        'name',
        'slug',
        'brand',
        'model_number',
        'category_id',
        'short_description',
        'full_description',
        'full_description_html',
        'main_image_path',
        'main_thumb_path',
        'main_image_alt',
        'price',
        'offer_price',
        'price_display_mode',
        'availability_status',
        'status',
        'is_featured',
        'is_demo',
        'display_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_demo' => 'boolean',
            'display_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return HasMany<ProductSpecification, $this>
     */
    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('display_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Publicly visible catalogue scope: enforces published status and hides
     * illustrative demo items unless PRODUCT_DEMO_MODE is explicitly enabled.
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->published()
            ->when(
                ! self::demoModeEnabled(),
                fn (Builder $q) => $q->where('is_demo', false)
            );
    }

    public function scopeDemo(Builder $query): Builder
    {
        return $query->where('is_demo', true);
    }

    public static function demoModeEnabled(): bool
    {
        return (bool) config('business.product_demo_mode', false);
    }

    /**
     * Curated studio-generated sample images available for demo product selection.
     *
     * @return array<int, array{key: string, label: string, image_path: string, thumb_path: string, alt_text: string}>
     */
    public static function demoAssetCatalog(): array
    {
        return [
            [
                'key' => 'ro-purifier-white',
                'label' => 'Classic White Wall-Mounted RO',
                'image_path' => 'assets/images/products/demo/ro-purifier-white.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-white-480.webp',
                'alt_text' => 'Classic white wall-mounted domestic RO water purifier with stainless dispensing tap',
            ],
            [
                'key' => 'ro-purifier-dark-glass',
                'label' => 'Premium Dark Glass RO Purifier',
                'image_path' => 'assets/images/products/demo/ro-purifier-dark-glass.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-dark-glass-480.webp',
                'alt_text' => 'Wall-mounted RO water purifier with dark smoked glass front panel and matte white body',
            ],
            [
                'key' => 'ro-purifier-compact',
                'label' => 'Slim Compact RO Purifier',
                'image_path' => 'assets/images/products/demo/ro-purifier-compact.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-compact-480.webp',
                'alt_text' => 'Compact narrow vertical domestic white RO water purifier with chrome outlet',
            ],
            [
                'key' => 'ro-purifier-silver',
                'label' => 'White & Brushed-Silver RO Purifier',
                'image_path' => 'assets/images/products/demo/ro-purifier-silver.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-silver-480.webp',
                'alt_text' => 'Wall-mounted white RO water purifier featuring vertical brushed-silver front trim',
            ],
            [
                'key' => 'ro-purifier-undersink',
                'label' => 'Under-Sink RO Purification System',
                'image_path' => 'assets/images/products/demo/ro-purifier-undersink.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-undersink-480.webp',
                'alt_text' => 'Compact domestic under-sink RO filtration assembly with pressurized white storage tank',
            ],
            [
                'key' => 'ro-purifier-countertop',
                'label' => 'Modern Countertop RO Purifier',
                'image_path' => 'assets/images/products/demo/ro-purifier-countertop.webp',
                'thumb_path' => 'assets/images/products/demo/ro-purifier-countertop-480.webp',
                'alt_text' => 'Freestanding white and deep-navy countertop RO water purifier with drip tray',
            ],
        ];
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function mainImageUrl(): ?string
    {
        return self::resolveAssetUrl($this->main_image_path);
    }

    public function mainThumbUrl(): ?string
    {
        if ($this->main_thumb_path) {
            return self::resolveAssetUrl($this->main_thumb_path);
        }

        return $this->mainImageUrl();
    }

    public static function resolveAssetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $trimmed = ltrim($path, '/');

        if (Str::startsWith($trimmed, 'assets/')) {
            return asset($trimmed);
        }

        return asset('storage/' . $trimmed);
    }

    public function resolvedMainImageAlt(): string
    {
        return trim((string) ($this->main_image_alt ?: $this->name));
    }

    /**
     * Return structured public pricing presentation obeying price_display_mode.
     * Never exposes hidden prices or invents missing amounts.
     *
     * @return array{mode: string, label: ?string, regular: ?string, offer: ?string}|null
     */
    public function resolvedPricing(): ?array
    {
        if ($this->price_display_mode === self::PRICE_HIDE) {
            return null;
        }

        if ($this->price_display_mode === self::PRICE_CONTACT || $this->price === null) {
            return [
                'mode' => self::PRICE_CONTACT,
                'label' => 'Contact for Price',
                'regular' => null,
                'offer' => null,
            ];
        }

        $regular = self::formatInr((float) $this->price);
        $hasValidOffer = $this->offer_price !== null
            && (float) $this->offer_price > 0
            && (float) $this->offer_price < (float) $this->price;

        $offer = $hasValidOffer ? self::formatInr((float) $this->offer_price) : null;

        return [
            'mode' => self::PRICE_SHOW,
            'label' => $offer ?? $regular,
            'regular' => $hasValidOffer ? $regular : null,
            'offer' => $offer,
        ];
    }

    public static function formatInr(float $amount): string
    {
        $hasFraction = abs($amount - floor($amount)) > 0.001;

        return '₹' . number_format($amount, $hasFraction ? 2 : 0);
    }

    public function availabilityLabel(): string
    {
        return match ($this->availability_status) {
            self::AVAIL_AVAILABLE => 'Available',
            self::AVAIL_OUT_OF_STOCK => 'Out of Stock',
            default => 'Enquire for Availability',
        };
    }

    /**
     * Build a customer-facing WhatsApp enquiry message containing only public product details.
     */
    public function whatsappEnquiryMessage(): string
    {
        if ($this->is_demo) {
            return "Hello Aarav Enterprises, I noticed the illustrative sample \"{$this->name}\" on your website. Please share whether a similar RO water purifier is currently available along with actual details and pricing.";
        }

        $details = [];
        if (! empty($this->brand)) {
            $details[] = 'Brand: ' . $this->brand;
        }
        if (! empty($this->model_number)) {
            $details[] = 'Model: ' . $this->model_number;
        }

        $suffix = count($details) > 0 ? ' (' . implode(', ', $details) . ')' : '';

        return "Hello Aarav Enterprises, I am interested in {$this->name}{$suffix}. Please share the actual product details, price and availability.";
    }

    public function whatsappEnquiryUrl(): string
    {
        $base = rtrim((string) config('business.contact.whatsapp_base', 'https://wa.me/919730602146'), '?');

        return $base . '?text=' . rawurlencode($this->whatsappEnquiryMessage());
    }

    /**
     * Return gallery images (main first, then additional) for public product detail views.
     *
     * @return array<int, array{url: string, thumb_url: string, alt: string}>
     */
    public function galleryItems(): array
    {
        $items = [];

        if ($mainUrl = $this->mainImageUrl()) {
            $items[] = [
                'url' => $mainUrl,
                'thumb_url' => $this->mainThumbUrl() ?? $mainUrl,
                'alt' => $this->resolvedMainImageAlt(),
            ];
        }

        foreach ($this->images as $extra) {
            $url = $extra->imageUrl();
            if ($url) {
                $items[] = [
                    'url' => $url,
                    'thumb_url' => $extra->thumbUrl() ?? $url,
                    'alt' => trim((string) ($extra->alt_text ?: $this->name)),
                ];
            }
        }

        return $items;
    }
}
