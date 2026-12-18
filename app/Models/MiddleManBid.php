<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MiddleManBid extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'min_tokens',
        'max_tokens',
        'min_price',
        'max_price',
        'status',
    ];

    protected $casts = [
        'min_tokens' => 'integer',
        'max_tokens' => 'integer',
        'min_price' => 'decimal:8',
        'max_price' => 'decimal:8',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
