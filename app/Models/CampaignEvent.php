<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignEvent extends Model
{
    use HasFactory;

    public const TYPE_SENT = 'sent';

    public const TYPE_FAILED = 'failed';

    public const TYPE_CLICK = 'click';

    public const TYPE_ORDER = 'order';

    protected $fillable = [
        'campaign_id',
        'event_type',
        'customer_phone_hash',
        'order_id',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function hashPhone(string $phone): string
    {
        return hash_hmac('sha256', $phone, (string) config('app.key'));
    }
}
