<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProMembership extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'price_paid',
        'token_reward',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'price_paid' => 'float',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public static function plans(): array
    {
        $tierNames = [
            1 => 'Essential',
            2 => 'Bronze',
            3 => 'Silver',
            4 => 'Gold',
            5 => 'Platinum',
            6 => 'Diamond',
            7 => 'Elite',
            8 => 'Master',
            9 => 'Titan',
            10 => 'Legend',
            11 => 'Cosmic',
            12 => 'Infinity',
        ];
        $prices = [30, 35, 50, 65, 80, 100, 125, 150, 180, 220, 260, 300];
        $plans = [];
        foreach ($tierNames as $planId => $tierName) {
            $plans[$planId] = [
                'name' => 'Pro ' . $tierName,
                'tier_name' => $tierName,
                'lifetime' => false,
                'duration_months' => 1,
                'daily_bonus' => $planId * 120,
                'speed_multiplier' => 1,
                'point_bonus' => $planId * 120,
                'price' => (float) $prices[$planId - 1],
            ];
        }

        return $plans;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('starts_at', '<=', now())
            ->where(function (Builder $query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
