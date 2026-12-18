<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TokenDetail extends Model
{
    protected $fillable = [
        'price',
        'official_launch_date',
    ];

    protected $casts = [
        'price' => 'decimal:10',
        'official_launch_date' => 'date',
    ];
}
