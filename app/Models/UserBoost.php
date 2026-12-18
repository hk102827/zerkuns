<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBoost extends Model
{
    protected $table = 'user_boosts';

    protected $fillable = [
        'user_id',
        'boost_type',
        'boost_id',
        'name',
        'description',
        'level',
        'purchased_price',
        'token_reward',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'purchased_price' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
