<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image_path',
        'thumb_path',
        'alt_text',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function imageUrl(): ?string
    {
        return Product::resolveAssetUrl($this->image_path);
    }

    public function thumbUrl(): ?string
    {
        if ($this->thumb_path) {
            return Product::resolveAssetUrl($this->thumb_path);
        }

        return $this->imageUrl();
    }
}
