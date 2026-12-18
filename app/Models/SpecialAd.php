<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecialAd extends Model
{
    protected $fillable = [
        'title',
        'link',
        'reward_points',
        'description',
        'sort_order',
        'status',
        'completion_mode',
        'view_duration_seconds',
    ];

    protected $casts = [
        'view_duration_seconds' => 'integer',
    ];

    public function completions(): HasMany
    {
        return $this->hasMany(UserSpecialAdCompletion::class);
    }
}
