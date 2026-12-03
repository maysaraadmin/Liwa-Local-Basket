<?php

namespace App\Models;

use App\Models\Concerns\HasOrderStateMachine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory;
    use HasOrderStateMachine;
    use Notifiable;
    use SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_READY = 'ready';

    public const STATUS_FULFILLED = 'fulfilled';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'reference',
        'customer_id',
        'customer_name',
        'customer_phone',
        'consent_given',
        'consent_version',
        'consent_at',
        'pickup_slot_id',
        'notes',
        'status',
        'locale',
        'source_qr_slug',
        'total_aed',
        'discount_code',
        'discount_aed',
        'payment_method',
        'payment_status',
        'payment_reference',
        'anonymized_at',
    ];

    protected function casts(): array
    {
        return [
            'consent_given' => 'boolean',
            'consent_at' => 'datetime',
            'total_aed' => 'decimal:2',
            'discount_aed' => 'decimal:2',
            'anonymized_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(PickupSlot::class, 'pickup_slot_id');
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }
}
