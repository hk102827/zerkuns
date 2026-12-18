<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPromotion extends Model
{
    protected $table = 'user_promotions';

    public static function durationPlans(): array
    {
        return [
            1 => ['days' => 1, 'price' => 10.00],
            7 => ['days' => 7, 'price' => 15.00],
            30 => ['days' => 30, 'price' => 20.00],
        ];
    }

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'website_link',
        'duration_days',
        'price_paid',
        'status',
        'purchased_at',
        'active_from',
        'expires_at',
        'completed_at',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'active_from' => 'datetime',
        'expires_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
