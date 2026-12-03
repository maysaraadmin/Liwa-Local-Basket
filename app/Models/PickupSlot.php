<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickupSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'pickup_location_id',
        'date',
        'start_time',
        'end_time',
        'capacity',
        'is_closed',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'capacity' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(PickupLocation::class, 'pickup_location_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isFull(): bool
    {
        if ($this->capacity === null) {
            return false;
        }

        $activeOrders = $this->orders()
            ->whereIn('status', ['confirmed', 'ready', 'fulfilled'])
            ->count();

        return $activeOrders >= $this->capacity;
    }

    public function isSelectable(): bool
    {
        return ! $this->is_closed && ! $this->isFull();
    }
}
