<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserLevelUpHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MiningLevelController extends Controller
{
    private const MONTHLY_REWARD_ZRK = 200;

    public function index()
    {
        $user = Auth::user();
        $user->recordMiningActivity();
        $user = $user->fresh();

        return view('user.level-up', [
            'user' => $user,
            'canClaim' => $user->canClaimMonthlyStreak(),
            'activeDays' => (int) $user->mining_active_days,
            'requiredDays' => now()->daysInMonth,
            'claimedStreakCount' => UserLevelUpHistory::where('user_id', $user->id)
                ->where('claim_type', 'monthly_streak')
                ->count(),
            'monthlyRewardZrk' => self::MONTHLY_REWARD_ZRK,
            'currentMiningRate' => BoostController::miningPointsPerSecondForUser($user),
        ]);
    }

    public function history()
    {
        $userId = Auth::id();
        $query = UserLevelUpHistory::query()
            ->where('user_id', $userId)
            ->where('claim_type', 'monthly_streak');

        $histories = (clone $query)
            ->orderByDesc('claimed_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();
        $totalClaims = (clone $query)->count();
        $totalMiningRateIncrease = (int) (clone $query)
            ->selectRaw('COALESCE(SUM(new_level - old_level), 0) as total_increase')
            ->value('total_increase');
        $totalRewardZrk = (int) (clone $query)->sum('reward_points');

        return view('user.monthly-streak-history', compact(
            'histories',
            'totalClaims',
            'totalMiningRateIncrease',
            'totalRewardZrk'
        ));
    }

    public function claim()
    {
        $userId = Auth::id();
        $claimed = DB::transaction(function () use ($userId) {
            $user = User::query()->lockForUpdate()->findOrFail($userId);

            if (!$user->canClaimMonthlyStreak()) {
                return false;
            }

            app(MinerController::class)->creditElapsedMining($user);
            if (!$user->claimMonthlyStreak()) {
                return false;
            }

            $user->points = (int) $user->points + self::MONTHLY_REWARD_ZRK;
            $user->save();

            UserLevelUpHistory::create([
                'user_id' => $user->id,
                'old_level' => 0,
                'new_level' => 0,
                'claim_type' => 'monthly_streak',
                'reward_points' => self::MONTHLY_REWARD_ZRK,
                'claimed_at' => now(),
            ]);

            return true;
        });

        if (!$claimed) {
            return redirect()->route('user.monthly-streak')->with('error', 'You need '.now()->daysInMonth.' consecutive active days and a valid daily visit to claim the monthly streak bonus.');
        }

        return redirect()->route('user.monthly-streak')->with('success', 'Monthly streak claimed! 200.00000 ZRK added to your balance.');
    }
}
