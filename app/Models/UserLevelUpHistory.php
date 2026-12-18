<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLevelUpHistory extends Model
{
    protected $table = 'user_level_up_histories';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'old_level',
        'new_level',
        'claim_type',
        'reward_points',
        'claimed_at',
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
