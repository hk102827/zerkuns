<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMiningHistory extends Model
{
    protected $fillable = [
        'user_id',
        'started_at',
        'ended_at',
        'duration_seconds',
        'mining_rate',
        'earned_amount',
        'credited_points',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'mining_rate' => 'decimal:16',
        'earned_amount' => 'decimal:12',
        'duration_seconds' => 'integer',
        'credited_points' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}