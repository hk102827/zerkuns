<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDrawParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'lucky_draw_id',
        'user_id',
        'token_reward',
        'status',
    ];

    public function luckyDraw()
    {
        return $this->belongsTo(LuckyDraw::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function entry()
    {
        return $this->belongsTo(LuckyDrawEntry::class, 'user_id', 'user_id');
    }
}
