<?php

namespace App\Models;

use App\Enums\ClassStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'images',
        'regular_price',
        'sale_price',
        'stock',
        'sort_order',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'images' => 'array',
            'regular_price' => 'integer',
            'sale_price' => 'integer',
            'stock' => 'integer',
            'sort_order' => 'integer',
            'status' => ClassStatus::class,
        ];
    }

    /**
     * Category this product belongs to.
     *
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * Student purchases recorded for this product.
     *
     * @return HasMany<ProductPurchase, $this>
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(ProductPurchase::class, 'product_id');
    }

    /**
     * Public URLs for all uploaded product gallery images.
     *
     * @return list<string>
     */
    public function imageUrls(): array
    {
        $paths = is_array($this->images) ? array_values(array_filter($this->images)) : [];

        return array_map(static fn (string $path): string => asset($path), $paths);
    }

    /**
     * Public URL for the primary cover image, if present.
     */
    public function primaryImageUrl(): ?string
    {
        $urls = $this->imageUrls();

        return $urls[0] ?? null;
    }

    /**
     * Effective selling price (sale price if set, otherwise regular price).
     */
    public function effectivePrice(): int
    {
        if ($this->sale_price !== null) {
            return (int) $this->sale_price;
        }

        return (int) $this->regular_price;
    }

    /**
     * Discount savings amount in BDT.
     */
    public function savingsAmount(): int
    {
        $regular = (int) $this->regular_price;
        $effective = $this->effectivePrice();

        return $regular > $effective ? ($regular - $effective) : 0;
    }
}
