<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSpecialAdView extends Model
{
    protected $fillable = [
        'user_id',
        'special_ad_id',
        'started_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function specialAd(): BelongsTo
    {
        return $this->belongsTo(SpecialAd::class);
    }
}
