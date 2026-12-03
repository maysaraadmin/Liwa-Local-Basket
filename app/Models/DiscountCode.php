<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_total_aed',
        'max_uses',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_total_aed' => 'decimal:2',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function isUsable(float $subtotal): bool
    {
        return $this->isUsableCents((int) round($subtotal * 100));
    }

    public function isUsableCents(int $subtotalCents): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }

        return $subtotalCents >= (int) round((float) $this->min_total_aed * 100);
    }

    public function discountFor(float $subtotal): float
    {
        return $this->discountForCents((int) round($subtotal * 100)) / 100;
    }

    public function discountForCents(int $subtotalCents): int
    {
        $valueCents = (int) round((float) $this->value * 100);

        if ($this->type === 'percent') {
            $discountCents = (int) round($subtotalCents * ($valueCents / 100));
        } else {
            $discountCents = $valueCents;
        }

        return (int) round(min($discountCents, $subtotalCents));
    }
}
