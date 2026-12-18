<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskHistory extends Model
{
    protected $table = 'task_histories';

    protected $fillable = [
        'ad_id',
        'title',
        'link',
        'description',
        'reward_points',
        'completion_mode',
        'view_duration_seconds',
        'duration_days',
        'status',
        'event',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];
}
