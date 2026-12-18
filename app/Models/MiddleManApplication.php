<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MiddleManApplication extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'profile_image',
        'cnic_number',
        'cnic_image',
        'cnic_front_image',
        'cnic_back_image',
        'selfie_with_cnic_image',
        'address',
        'experience',
        'contact_method',
        'availability',
        'status',
        'fee_paid',
        'submitted_at',
    ];

    protected $casts = [
        'fee_paid' => 'float',
        'submitted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activeBids(): HasMany
    {
        return $this->hasMany(MiddleManBid::class, 'user_id', 'user_id')
            ->where('status', 'active')
            ->latest();
    }

    public function payment(): HasOne
    {
        return $this->hasOne(CryptoPayment::class, 'purpose_id')
            ->where('purpose', 'middle_man_application')
            ->latestOfMany();
    }
}
