<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDrawWinner extends Model
{
    use HasFactory;

    protected $fillable = [
        'lucky_draw_id',
        'user_id',
        'box_title',
        'prize_amount',
        'token_reward',
        'status',
        'opened_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'prize_amount' => 'decimal:2',
        'token_reward' => 'integer',
    ];

    public function luckyDraw()
    {
        return $this->belongsTo(LuckyDraw::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function luckyDrawEntry()
    {
        return $this->hasOne(LuckyDrawEntry::class, 'user_id', 'user_id');
    }
}
