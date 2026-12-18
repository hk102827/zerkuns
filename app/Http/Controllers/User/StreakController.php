<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserWeeklyStreakClaim;
use App\Services\WeeklyStreakService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StreakController extends Controller
{
    private const WEEKLY_REWARD_ZRK = 100;

    public function index()
    {
        $user = Auth::user()->fresh();
        $today = now()->startOfDay();
        $lastCheckin = $user->last_checkin_date
            ? Carbon::parse($user->last_checkin_date)->startOfDay()
            : null;
        $yesterday = $today->copy()->subDay();
        $currentStreak = $lastCheckin && $lastCheckin->greaterThanOrEqualTo($yesterday)
            ? (int) $user->current_streak
            : 0;
        $claimedWeeks = (int) $user->weekly_streak_claimed_weeks;
        $weekCompleted = $currentStreak % 7;
        if ($weekCompleted === 0 && $currentStreak > 0) {
            $weekCompleted = 7;
        }
        $claimedDays = [];

        $canClaimWeeklyBonus = $currentStreak >= (($claimedWeeks + 1) * 7);
        if ($canClaimWeeklyBonus) {
            $weekCompleted = 7;
        }

        for ($day = 0; $day < $weekCompleted; $day++) {
            $claimedDays[$day] = true;
        }

        $weeklyRewardHours = 0;
        $weeklyRewardZrk = self::WEEKLY_REWARD_ZRK;
        $claimedStreakCount = UserWeeklyStreakClaim::where('user_id', $user->id)->count();
        $currentMiningTime = MinerController::miningCycleDurationLabel($user);

        return view('user.more.streak', compact(
            'claimedDays',
            'currentStreak',
            'weekCompleted',
            'canClaimWeeklyBonus',
            'claimedStreakCount',
            'weeklyRewardHours',
            'weeklyRewardZrk',
            'currentMiningTime'
        ));
    }

    public function history()
    {
        $userId = Auth::id();
        $claims = UserWeeklyStreakClaim::query()
            ->where('user_id', $userId)
            ->orderByDesc('claimed_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();
        $totalClaims = UserWeeklyStreakClaim::where('user_id', $userId)->count();
        $totalBonusHours = (int) UserWeeklyStreakClaim::where('user_id', $userId)->sum('bonus_hours');
        $totalRewardPoints = (int) UserWeeklyStreakClaim::where('user_id', $userId)->sum('reward_points');

        return view('user.more.weekly-streak-history', compact(
            'claims',
            'totalClaims',
            'totalBonusHours',
            'totalRewardPoints'
        ));
    }

    public function checkin(WeeklyStreakService $weeklyStreakService)
    {
        $user = Auth::user();
        $newStreak = $weeklyStreakService->recordDailyCheckin($user);
        $user = $user->fresh();

        return response()->json([
            'success' => true,
            'message' => $newStreak
                ? 'Day '.$newStreak.' streak counted automatically.'
                : 'Today’s streak was already counted.',
            'points' => $user->points,
            'earned' => 0,
            'current_streak' => (int) $user->current_streak,
            'best_streak' => (int) $user->best_streak,
        ]);
    }

    public function claimWeeklyBonus()
    {
        $userId = Auth::id();
        $claimed = DB::transaction(function () use ($userId): bool {
            $user = User::query()->lockForUpdate()->findOrFail($userId);
            $lastCheckin = $user->last_checkin_date
                ? Carbon::parse($user->last_checkin_date)->startOfDay()
                : null;

            if (!$lastCheckin || $lastCheckin->lt(now()->startOfDay()->subDay())) {
                return false;
            }

            $nextClaimDay = ((int) $user->weekly_streak_claimed_weeks + 1) * 7;
            if ((int) $user->current_streak < $nextClaimDay) {
                return false;
            }

            $user->weekly_streak_claimed_weeks = (int) $user->weekly_streak_claimed_weeks + 1;
            $user->points = (int) $user->points + self::WEEKLY_REWARD_ZRK;

            $user->save();
            UserWeeklyStreakClaim::create([
                'user_id' => $user->id,
                'streak_day' => $nextClaimDay,
                'bonus_hours' => 0,
                'reward_points' => self::WEEKLY_REWARD_ZRK,
                'claimed_at' => now(),
            ]);

            return true;
        });

        if (!$claimed) {
            return redirect()->route('user.weekly-streak')
                ->with('error', 'Complete the next 7 consecutive check-ins before claiming your mining-time reward.');
        }

        return redirect()->route('user.weekly-streak')
            ->with('success', 'Weekly streak claimed! 100.00000 ZRK added to your balance.');
    }
}
