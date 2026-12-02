<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'message_template',
        'audience_type',
        'audience_filter',
        'slug',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'audience_filter' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(CampaignEvent::class);
    }
}
