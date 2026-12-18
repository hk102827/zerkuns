<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LuckyDrawEntry extends Model
{
    protected $fillable = [
        'user_id',
        'entry_payment_id',
        'token_reward',
        'is_active',
        'entered_at',
        'won_at',
    ];

    protected $casts = [
        'token_reward' => 'integer',
        'is_active' => 'boolean',
        'entered_at' => 'datetime',
        'won_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(CryptoPayment::class, 'entry_payment_id');
    }
}
