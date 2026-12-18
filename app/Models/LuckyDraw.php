<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDraw extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'entry_fee',
        'draw_month',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function participants()
    {
        return $this->hasMany(LuckyDrawParticipant::class);
    }

    public function winners()
    {
        return $this->hasMany(LuckyDrawWinner::class);
    }
}
