<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\BoostController;
use App\Models\ProMembership;
use App\Models\User;
use App\Models\UserBoost;
use App\Services\ReferralCommissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MinerController extends Controller
{
    private const LEVEL_ONE_DURATION_SECONDS = 24 * 60 * 60;

    public function start()
    {
        $user = Auth::user()->fresh();

        $this->extendLegacyTimeBoostCycle($user);

        $activeMembership = $user->pro_membership_id
            ? ProMembership::query()->active()->whereKey($user->pro_membership_id)->first()
            : null;
        $lifetimeMembershipActive = $activeMembership && !$activeMembership->expires_at;
        $standardCycleActive = $user->mining_started_at
            && $user->mining_ends_at
            && now()->lt($user->mining_ends_at);

        if ($lifetimeMembershipActive || $standardCycleActive) {
            $this->creditElapsedMining($user);
            return $this->statusResponse($user->fresh());
        }

        $this->creditElapsedMining($user);

        if (!$this->activateActiveProMembership($user)
            && (!$user->mining_started_at || !$user->mining_ends_at || now()->gte($user->mining_ends_at))) {
            $startedAt = now();
            $user->mining_started_at = $startedAt;
            $user->mining_last_credited_at = $startedAt;
            $user->mining_ends_at = $this->miningEndsAt($user, $startedAt);
            $user->pro_membership_id = null;
            $user->save();
        }

        return $this->statusResponse($user->fresh());
    }

    public static function dashboardBalanceForUser(User $user): float
    {
        $isMining = $user->mining_started_at
            && (!$user->mining_ends_at || now()->lt($user->mining_ends_at));
        $creditUntil = $user->mining_ends_at ? now()->min($user->mining_ends_at) : now();
        $pendingSeconds = $isMining && $user->mining_last_credited_at
            ? max(0, $user->mining_last_credited_at->diffInSeconds($creditUntil))
            : 0;
        $fractionalPoints = (float) ($user->mining_fractional_points ?? 0);
        $rate = BoostController::miningPointsPerSecondForUser($user);

        return round((float) $user->points + $fractionalPoints + ($pendingSeconds * $rate), 12);
    }

    public function status()
    {
        $user = Auth::user()->fresh();
        $this->extendLegacyTimeBoostCycle($user);

        $cycleAlreadyActive = $user->mining_started_at
            && $user->mining_ends_at
            && now()->lt($user->mining_ends_at);

        $this->creditElapsedMining($user);

        if (!$cycleAlreadyActive) {
            $this->activateActiveProMembership($user, true);
        }

        return $this->statusResponse($user->fresh());
    }

    public function creditElapsedMining(User $user): void
    {
        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $hasLifetimeMembership = $lockedUser->pro_membership_id
                && ProMembership::query()
                    ->whereKey($lockedUser->pro_membership_id)
                    ->active()
                    ->whereNull('expires_at')
                    ->exists();
            if (!$lockedUser->mining_started_at
                || !$lockedUser->mining_last_credited_at
                || (!$lockedUser->mining_ends_at && !$hasLifetimeMembership)) {
                return;
            }

            $creditUntil = $lockedUser->mining_ends_at
                ? now()->min($lockedUser->mining_ends_at)
                : now();
            $seconds = max(0, $lockedUser->mining_last_credited_at->diffInSeconds($creditUntil));
            $minedPoints = 0;
            $creditedSeconds = 0;

            if ($seconds > 0) {
                $pointsPerDay = BoostController::miningPointsPerDayForUser($lockedUser);
                $pointsPerSecond = $pointsPerDay / 86400;
                $fractionalPoints = (float) ($lockedUser->mining_fractional_points ?? 0);
                $totalAccrued = $fractionalPoints + ($seconds * $pointsPerSecond);
                $minedPoints = (int) floor($totalAccrued + 1e-12);
                $lockedUser->mining_fractional_points = round($totalAccrued - $minedPoints, 12);

                if ($minedPoints > 0) {
                    $lockedUser->points = (int) $lockedUser->points + $minedPoints;
                    $lockedUser->total_mined_tokens = (int) $lockedUser->total_mined_tokens + $minedPoints;
                }
                $lockedUser->total_clicks = (int) $lockedUser->total_clicks + $seconds;
                $lockedUser->mining_last_credited_at = $lockedUser->mining_last_credited_at->copy()->addSeconds($seconds);
            }

            if ($lockedUser->mining_ends_at && $creditUntil->gte($lockedUser->mining_ends_at)) {
                $uncreditedSeconds = max(0, $seconds - $creditedSeconds);
                $lockedUser->total_clicks = (int) $lockedUser->total_clicks + $uncreditedSeconds;
                $lockedUser->mining_last_credited_at = $creditUntil;
                $lockedUser->mining_started_at = null;
                $lockedUser->pro_membership_id = null;
            }

            if ($seconds > 0 || !$lockedUser->mining_started_at) {
                $lockedUser->save();
                if ($minedPoints > 0) {
                    app(ReferralCommissionService::class)->awardForMining($lockedUser, $minedPoints);
                }
            }

            $user->setRawAttributes($lockedUser->getAttributes(), true);
        });
    }

    public function applyTimeBoostToActiveCycle(User $user): void
    {
        if ($this->activateActiveProMembership($user)) {
            return;
        }

        $startedAt = now();
        $user->mining_started_at = $startedAt;
        $user->mining_last_credited_at = $startedAt;
        $user->mining_ends_at = $this->miningEndsAt($user, $startedAt);
        $user->pro_membership_id = null;
        $user->save();
    }

    public function extendActiveCycleBy(int $hours, User $user): void
    {
        if ($hours < 1
            || !$user->mining_started_at
            || !$user->mining_ends_at
            || now()->gte($user->mining_ends_at)) {
            return;
        }

        $user->mining_ends_at = $user->mining_ends_at->copy()->addHours($hours);
        $user->save();
    }

    private function extendLegacyTimeBoostCycle(User $user): void
    {
        if (!$user->mining_started_at || !$user->mining_ends_at || $user->pro_membership_id) {
            return;
        }

        $boost = $this->highestTimeBoost($user);
        if (!$boost) {
            return;
        }

        $monthlyEnd = $user->mining_started_at->copy()
            ->addMonthsNoOverflow($boost['months'])
            ->addHours(self::speedMiningTimeBonusHours($user));
        if ($user->mining_ends_at->lt($monthlyEnd)) {
            $user->mining_ends_at = $monthlyEnd;
            $user->save();
        }
    }

    private function miningEndsAt($user, $startedAt)
    {
        $proMembership = $user->pro_membership_id
            ? ProMembership::find($user->pro_membership_id)
            : null;
        if ($proMembership
            && (!$proMembership->expires_at || $proMembership->expires_at->gt($startedAt))) {
            return $proMembership->expires_at;
        }

        $boost = $this->highestTimeBoost($user);
        $speedBonusHours = self::speedMiningTimeBonusHours($user);

        if ($boost) {
            return $startedAt->copy()->addMonthsNoOverflow($boost['months'])->addHours($speedBonusHours);
        }

        return $startedAt->copy()->addSeconds(
            self::LEVEL_ONE_DURATION_SECONDS + ($speedBonusHours * 60 * 60)
        );
    }

    private function miningDurationSeconds($user, $startedAt): int
    {
        $endsAt = $this->miningEndsAt($user, $startedAt);

        return $endsAt ? (int) $startedAt->diffInSeconds($endsAt) : 0;
    }

    public static function miningCycleDurationSeconds(User $user): int
    {
        if ($user->mining_started_at && $user->mining_ends_at && $user->mining_ends_at->gt($user->mining_started_at)) {
            return (int) $user->mining_started_at->diffInSeconds($user->mining_ends_at);
        }

        $membership = ProMembership::where('user_id', $user->id)
            ->active()
            ->latest('starts_at')
            ->first();
        if ($membership) {
            return $membership->expires_at
                ? (int) now()->diffInSeconds($membership->expires_at)
                : 0;
        }

        $boostId = UserBoost::where('user_id', $user->id)
            ->where('boost_type', 'auto_mining')
            ->max('boost_id');
        $months = BoostController::TIME_BOOSTERS[(int) $boostId]['months'] ?? 0;
        if ($months > 0) {
            return (int) now()->diffInSeconds(
                now()->copy()->addMonthsNoOverflow($months)
                    ->addHours(self::speedMiningTimeBonusHours($user))
            );
        }

        return self::LEVEL_ONE_DURATION_SECONDS
            + self::speedMiningTimeBonusHours($user) * 60 * 60;
    }

    public static function miningCycleDurationLabel(User $user): string
    {
        $hasLifetimeMembership = ProMembership::where('user_id', $user->id)
            ->active()
            ->whereNull('expires_at')
            ->exists();

        return $hasLifetimeMembership
            ? 'Lifetime'
            : self::formatMiningDuration(self::miningCycleDurationSeconds($user));
    }

    public static function formatMiningDuration(int $seconds): string
    {
        if ($seconds === 24 * 60 * 60) {
            return '24 hours';
        }

        $days = intdiv($seconds, 86400);
        $hours = intdiv($seconds % 86400, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $parts = [];

        if ($days > 0) {
            $parts[] = $days . ' day' . ($days === 1 ? '' : 's');
        }
        if ($hours > 0 || $days > 0) {
            $parts[] = $hours . ' hour' . ($hours === 1 ? '' : 's');
        }
        if ($minutes > 0 && $days === 0) {
            $parts[] = $minutes . ' minute' . ($minutes === 1 ? '' : 's');
        }

        return $parts ? implode(' ', $parts) : 'Less than a minute';
    }

    private function activateActiveProMembership(User $user, bool $preserveActiveCycle = false): bool
    {
        if ($preserveActiveCycle
            && $user->mining_started_at
            && $user->mining_ends_at
            && now()->lt($user->mining_ends_at)) {
            return true;
        }

        $membership = ProMembership::where('user_id', $user->id)
            ->active()
            ->latest('starts_at')
            ->first();

        if (!$membership) {
            return false;
        }

        if ($user->pro_membership_id === $membership->id
            && $user->mining_started_at
            && (!$user->mining_ends_at || now()->lt($user->mining_ends_at))) {
            return true;
        }

        $startedAt = now();
        $user->mining_started_at = $startedAt;
        $user->mining_last_credited_at = $startedAt;
        $user->mining_ends_at = $membership->expires_at;
        $user->pro_membership_id = $membership->id;
        $user->save();

        return true;
    }

    private function highestTimeBoost($user): array
    {
        $boostId = UserBoost::where('user_id', $user->id)
            ->where('boost_type', 'auto_mining')
            ->max('boost_id');

        return BoostController::TIME_BOOSTERS[(int) $boostId] ?? [];
    }

    private static function speedMiningTimeBonusHours(User $user): int
    {
        $boostIds = UserBoost::query()
            ->where('user_id', $user->id)
            ->where('boost_type', 'booster')
            ->pluck('boost_id')
            ->map(fn ($id) => (int) $id)
            ->unique();

        return (int) $boostIds->sum(
            fn (int $id) => BoostController::BOOSTERS[$id]['mining_time_bonus_hours'] ?? 0
        );
    }

    private function statusResponse($user)
    {
        $proMembership = $user->pro_membership_id
            ? ProMembership::query()->active()->whereKey($user->pro_membership_id)->first()
            : null;
        $lifetime = $proMembership && !$proMembership->expires_at;
        $active = $user->mining_started_at
            && ($lifetime || ($user->mining_ends_at && now()->lt($user->mining_ends_at)));
        $remaining = $active && !$lifetime
            ? (int) max(0, now()->diffInSeconds($user->mining_ends_at, false))
            : 0;
        $duration = $lifetime
            ? 0
            : ($user->mining_started_at && $user->mining_ends_at
            ? (int) $user->mining_started_at->diffInSeconds($user->mining_ends_at)
            : $this->miningDurationSeconds($user, now()));
        $timeBoost = $this->highestTimeBoost($user);
        $cycleLabel = $proMembership
            ? ($lifetime ? 'Lifetime' : '1 year')
            : (($timeBoost['months'] ?? null)
                ? $timeBoost['months'] . ' ' . ($timeBoost['months'] === 1 ? 'month' : 'months')
                : max(2, (int) floor($duration / 3600)) . '-hour');

        $pointsPerDay = BoostController::miningPointsPerDayForUser($user);
        $pointsPerSecond = round($pointsPerDay / 86400, 12);

        return response()->json([
            'ok' => true,
            'points' => (float) $user->points,
            'tokens' => (float) $user->points,
            'total_mined_tokens' => (float) $user->total_mined_tokens,
            'active' => (bool) $active,
            'remaining' => $remaining,
            'duration' => $duration,
            'cycle_label' => $cycleLabel,
            'lifetime' => (bool) $lifetime,
            'mining_started_at' => $user->mining_started_at?->toIso8601String(),
            'live_mining' => round(self::dashboardBalanceForUser($user) - (float) $user->points, 12),
            'points_per_day' => $pointsPerDay,
            'tokens_per_day' => $pointsPerDay,
            'points_per_second' => $pointsPerSecond,
            'tokens_per_second' => $pointsPerSecond,
        ]);
    }
}
