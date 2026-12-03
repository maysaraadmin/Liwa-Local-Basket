<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickupLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_ar',
        'address',
        'qr_slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function slots(): HasMany
    {
        return $this->hasMany(PickupSlot::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
