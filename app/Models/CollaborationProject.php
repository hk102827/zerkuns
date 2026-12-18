<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollaborationProject extends Model
{
    public const SUBMISSION_FEE = 5.00;

    protected $fillable = [
        'user_id',
        'title',
        'platform',
        'link',
        'description',
        'contact_details',
        'offer_details',
        'status',
        'submission_fee',
        'paid_at',
    ];

    protected $casts = [
        'submission_fee' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
