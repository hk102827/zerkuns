<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const MAX_MINING_LEVEL = 12;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'suspended_at',
        'suspension_reason',
        'points',
        'total_clicks',
        'is_admin',
        'referral_code',
        'referred_by',
        'referral_earnings',
        'mining_level',
        'last_daily_visit_at',
        'mining_active_days',
        'monthly_streak_bonus',
        'last_level_claim_month',
        'mining_started_at',
        'mining_last_credited_at',
        'mining_ends_at',
        'pro_membership_id',
        'weekly_streak_bonus_hours',
        'weekly_streak_claimed_weeks',
        'monthly_streak_bonus_hours',
        'legal_accepted_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'suspended_at' => 'datetime',
            'legal_accepted_at' => 'datetime',
            'password' => 'hashed',
            'last_checkin_date' => 'date',
            'last_daily_visit_at' => 'datetime',
            'mining_started_at' => 'datetime',
            'mining_last_credited_at' => 'datetime',
            'mining_ends_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (blank($user->zrk_address)) {
                do {
                    $address = '0x' . bin2hex(random_bytes(20));
                } while (static::where('zrk_address', $address)->exists());

                $user->zrk_address = $address;
            }
        });
    }

    public function currentMiningMultiplier(): int
    {
        return max(1, (int) $this->mining_level ?: 1);
    }

    public function proMembership(): BelongsTo
    {
        return $this->belongsTo(ProMembership::class);
    }

    public function luckyDrawEntry(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(LuckyDrawEntry::class);
    }

    public function luckyDrawWinnings(): HasMany
    {
        return $this->hasMany(LuckyDrawWinner::class);
    }

    public function hasVisitedToday(): bool
    {
        if (!Schema::hasColumn('users', 'last_daily_visit_at')) {
            return false;
        }

        if (!$this->last_daily_visit_at) {
            return false;
        }

        return $this->last_daily_visit_at->isToday();
    }

    public function recordMiningActivity(): void
    {
        if (!Schema::hasColumn('users', 'last_daily_visit_at') || !Schema::hasColumn('users', 'mining_active_days')) {
            return;
        }

        $today = now()->startOfDay();
        $last = $this->last_daily_visit_at ? $this->last_daily_visit_at->startOfDay() : null;

        if ($last && $last->diffInDays($today) > 1) {
            $this->mining_active_days = 1;
        } elseif ($last && $last->isSameDay($today)) {
            // same day: do not double count
            return;
        } else {
            $this->mining_active_days = (int) $this->mining_active_days + 1;
        }

        $this->last_daily_visit_at = now();
        $this->save();
    }

    public function markDailyVisit(): void
    {
        $this->recordMiningActivity();
    }

    public function canClaimMonthlyStreak(): bool
    {
        if (!Schema::hasColumn('users', 'monthly_streak_bonus') || !Schema::hasColumn('users', 'last_daily_visit_at') || !Schema::hasColumn('users', 'mining_active_days')) {
            return false;
        }

        return (int) $this->mining_active_days >= now()->daysInMonth
            && $this->hasVisitedToday();
    }

    public function claimMonthlyStreak(): bool
    {
        if (!$this->canClaimMonthlyStreak()) {
            return false;
        }

        $this->mining_active_days = 0;
        $this->last_daily_visit_at = now();
        $this->save();

        return true;
    }
}
