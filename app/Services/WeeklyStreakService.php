<?php

namespace App\Services;

use App\Models\StreakCheckin;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class WeeklyStreakService
{
    public function recordDailyCheckin(User $user): ?int
    {
        return DB::transaction(function () use ($user): ?int {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            $today = now()->startOfDay();
            $todayString = $today->toDateString();

            if (StreakCheckin::where('user_id', $lockedUser->id)
                ->whereDate('checkin_date', $todayString)
                ->exists()) {
                return null;
            }

            $lastCheckin = $lockedUser->last_checkin_date
                ? Carbon::parse($lockedUser->last_checkin_date)->startOfDay()
                : null;
            if ($lastCheckin && $lastCheckin->equalTo($today)) {
                return null;
            }

            $continuesStreak = $lastCheckin && $lastCheckin->equalTo($today->copy()->subDay());
            $newStreak = $continuesStreak ? (int) $lockedUser->current_streak + 1 : 1;

            if (!$continuesStreak) {
                $lockedUser->weekly_streak_claimed_weeks = 0;
            }

            $lockedUser->current_streak = $newStreak;
            $lockedUser->best_streak = max($newStreak, (int) $lockedUser->best_streak);
            $lockedUser->last_checkin_date = $todayString;
            $lockedUser->save();

            StreakCheckin::create([
                'user_id' => $lockedUser->id,
                'checkin_date' => $todayString,
                'day_of_week' => (($newStreak - 1) % 7) + 1,
                'reward_points' => 0,
            ]);

            return $newStreak;
        });
    }
}
