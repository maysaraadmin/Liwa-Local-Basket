<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'producer_id',
        'category_id',
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'price_aed',
        'unit',
        'image_path',
        'stock_status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_aed' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function producer(): BelongsTo
    {
        return $this->belongsTo(Producer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Products that are active and belong to an active producer (storefront-visible).
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->whereHas('producer', fn ($query) => $query->where('is_active', true));
    }

    public function isSoldOut(): bool
    {
        return $this->stock_status === 'sold_out';
    }

    /**
     * @return array{min: float, max: float, has_range: bool}
     */
    public function priceRange(): array
    {
        $prices = $this->variants
            ->where('is_active', true)
            ->pluck('price_aed')
            ->map(fn ($price) => (float) $price);

        if ($prices->isEmpty()) {
            $price = (float) $this->price_aed;

            return ['min' => $price, 'max' => $price, 'has_range' => false];
        }

        return ['min' => (float) $prices->min(), 'max' => (float) $prices->max(), 'has_range' => true];
    }
}
