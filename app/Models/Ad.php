<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'link',
        'reward_points',
        'description',
        'status',
        'completion_mode',
        'view_duration_seconds',
        'duration_days',
        'expires_at',
    ];

    protected $attributes = [
        'completion_mode' => 'click',
        'view_duration_seconds' => 15,
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(fn (Ad $ad) => $ad->recordHistory('created'));

        static::updated(function (Ad $ad): void {
            if ($ad->wasChanged(['status', 'duration_days', 'expires_at'])) {
                $ad->recordHistory('updated');
            }
        });
    }

    public static function expirePastDue(): void
    {
        static::query()
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id')
            ->get()
            ->each(fn (Ad $ad) => $ad->update(['status' => 'inactive']));
    }

    private function recordHistory(string $event): void
    {
        TaskHistory::create([
            'ad_id' => $this->id,
            'title' => $this->title,
            'link' => $this->link,
            'description' => $this->description,
            'reward_points' => $this->reward_points,
            'completion_mode' => $this->completion_mode,
            'view_duration_seconds' => $this->view_duration_seconds,
            'duration_days' => $this->duration_days,
            'status' => $this->status,
            'event' => $event,
            'changed_at' => now(),
        ]);
    }
}
