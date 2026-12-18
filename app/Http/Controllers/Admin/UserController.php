<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\BoostController;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\ProMembership;
use App\Models\ReferralHistory;
use App\Models\User;
use App\Models\UserBoost;
use App\Models\UserLevelUpHistory;
use App\Models\UserPointAdjustment;
use App\Models\UserAdCompletion;
use App\Models\UserSpecialAdCompletion;
use App\Models\UserWeeklyStreakClaim;
use App\Models\UserTokenTransfer;
use App\Models\UserMiningHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->where('is_admin', false);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        $users = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $details = $this->loadUserDetails($user);

        return view('admin.users.show', compact('user', 'details'));
    }

    public function manage(User $user): View
    {
        abort_if($user->is_admin, 404);

        return view('admin.users.manage', compact('user'));
    }

    public function updateAccount(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'referral_code' => ['nullable', 'string', 'max:20', 'unique:users,referral_code,' . $user->id],
            'email_verified' => ['required', 'boolean'],
            'total_mined_tokens' => ['sometimes', 'required', 'integer', 'min:0'],
            'total_clicks' => ['sometimes', 'required', 'integer', 'min:0'],
            'referral_earnings' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999999999.99'],
            'mining_level' => ['sometimes', 'required', 'integer', 'min:1', 'max:' . User::MAX_MINING_LEVEL],
            'monthly_streak_bonus' => ['sometimes', 'required', 'integer', 'min:0'],
            'mining_active_days' => ['sometimes', 'required', 'integer', 'min:0'],
            'current_streak' => ['sometimes', 'required', 'integer', 'min:0'],
            'best_streak' => ['sometimes', 'required', 'integer', 'min:0'],
            'last_checkin_date' => ['sometimes', 'nullable', 'date'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $normalizedReferralCode = $validated['referral_code'] !== null
            ? strtoupper(trim($validated['referral_code']))
            : null;
        if ($normalizedReferralCode !== null && User::where('referral_code', $normalizedReferralCode)->whereKeyNot($user->id)->exists()) {
            return back()->withErrors(['referral_code' => 'This referral code is already assigned to another user.'])->withInput();
        }

        DB::transaction(function () use ($user, $validated, $normalizedReferralCode) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $lockedUser->name = trim($validated['name']);
            $lockedUser->email = strtolower(trim($validated['email']));
            $lockedUser->referral_code = $normalizedReferralCode;
            $lockedUser->email_verified_at = $validated['email_verified']
                ? ($lockedUser->email_verified_at ?? now())
                : null;
            foreach ([
                'total_mined_tokens',
                'total_clicks',
                'referral_earnings',
                'mining_level',
                'monthly_streak_bonus',
                'mining_active_days',
                'current_streak',
                'best_streak',
                'last_checkin_date',
            ] as $field) {
                if (array_key_exists($field, $validated)) {
                    $lockedUser->{$field} = $validated[$field];
                }
            }

            if (!empty($validated['new_password'])) {
                $lockedUser->password = Hash::make($validated['new_password']);
            }

            $lockedUser->save();

        });

        return redirect()->route('admin.users.manage', $user)
            ->with('success', 'User account details updated successfully.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 404);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $activating = (bool) $validated['is_active'];
        $user->is_active = $activating;
        $user->suspended_at = $activating ? null : ($user->suspended_at ?? now());
        $user->suspension_reason = $activating ? null : (trim($validated['reason'] ?? '') ?: null);
        $user->save();

        $message = $user->is_active
            ? 'User account activated successfully.'
            : 'User account suspended. Their current and future user access is blocked.';

        return redirect()->route('admin.users.manage', $user)->with('success', $message);
    }

    public function updatePoints(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 404);

        $validated = $request->validate([
            'action' => ['required', 'in:add,subtract'],
            'amount' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $adjustedAmount = DB::transaction(function () use ($validated, $user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $amount = (int) $validated['amount'];
            $currentPoints = (int) $lockedUser->points;
            $adjustedAmount = $validated['action'] === 'add' ? $amount : min($amount, $currentPoints);
            $lockedUser->points = $validated['action'] === 'add'
                ? $currentPoints + $adjustedAmount
                : $currentPoints - $adjustedAmount;
            $lockedUser->save();

            if ($adjustedAmount > 0) {
                UserPointAdjustment::create([
                    'user_id' => $lockedUser->id,
                    'admin_id' => auth('admin')->id(),
                    'action' => $validated['action'],
                    'amount' => $adjustedAmount,
                    'reason' => filled($validated['reason'] ?? null) ? trim($validated['reason']) : null,
                ]);
            }

            return $adjustedAmount;
        });

        if ($validated['action'] === 'subtract' && $adjustedAmount === 0) {
            return back()->withErrors(['amount' => 'This user has no ZRK balance to subtract.'])->withInput();
        }

        $actionLabel = $validated['action'] === 'add' ? 'added' : 'subtracted';

        return redirect()->route('admin.users.manage', $user)->with('success', "ZRK {$actionLabel} successfully.");
    }

    private function loadUserDetails(User $user): array
    {
        $memberships = ProMembership::where('user_id', $user->id)->latest('starts_at')->get();
        $boosts = UserBoost::where('user_id', $user->id)->latest()->get();
        $weeklyStreakClaims = UserWeeklyStreakClaim::where('user_id', $user->id)->orderByDesc('claimed_at')->get();
        $monthlyStreakHistory = UserLevelUpHistory::where('user_id', $user->id)
            ->where('claim_type', 'monthly_streak')
            ->orderByDesc('claimed_at')
            ->get();
        $referralsSent = ReferralHistory::where('user_id', $user->id)
            ->with('referredUser:id,name,email,zrk_address,created_at')
            ->orderByDesc('updated_at')
            ->get();
        $referredUsers = User::where('referred_by', $user->id)->latest()->get();
        $levelOneIds = $referredUsers->pluck('id');
        $levelTwoIds = $levelOneIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelOneIds)->pluck('id');
        $levelThreeIds = $levelTwoIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelTwoIds)->pluck('id');
        $totalTeam = $levelOneIds->count() + $levelTwoIds->count() + $levelThreeIds->count();
        $luckyDraws = LuckyDrawParticipant::where('user_id', $user->id)->with('luckyDraw')->latest()->get();
        $luckyWins = LuckyDrawWinner::where('user_id', $user->id)->with('luckyDraw')->latest()->get();
        $sentTransfers = (int) UserTokenTransfer::where('sender_id', $user->id)->sum('amount');
        $receivedTransfers = (int) UserTokenTransfer::where('recipient_id', $user->id)->sum('amount');
        $luckyDrawEntryTokens = (int) $luckyDraws->sum('token_reward');
        $luckyDrawWonTokens = (int) $luckyWins
            ->filter(fn ($win) => $win->status === 'opened' || ($win->status === 'confirmed' && $win->opened_at !== null))
            ->sum('token_reward');
        $referralEarningTokens = (float) ($user->referral_earnings ?? 0);
        $proMembershipTokens = (int) $memberships->sum('token_reward');
        $speedBoosterTokens = (int) $boosts->where('boost_type', 'booster')->sum('token_reward');
        $miningBoosterTokens = (int) $boosts->where('boost_type', 'auto_mining')->sum('token_reward');
        $taskEarnedTokens = (int) UserAdCompletion::where('user_id', $user->id)->sum('reward_points')
            + (int) UserSpecialAdCompletion::where('user_id', $user->id)->sum('reward_points');
        $weeklyStreakTokens = (int) $weeklyStreakClaims->sum('reward_points');
        $monthlyStreakTokens = (int) $monthlyStreakHistory->sum('reward_points');
        $miningHistory = UserMiningHistory::where('user_id', $user->id);
        $recordedMining = (float) (clone $miningHistory)->sum('earned_amount');
        $recordedMiningPoints = (int) (clone $miningHistory)->sum('credited_points');
        $miningTokens = max(0, (int) ($user->total_mined_tokens ?? 0) - $recordedMiningPoints) + $recordedMining;
        $luckyDrawTokens = $luckyDrawEntryTokens + $luckyDrawWonTokens;
        $totalTokensFromRequestedSources = $miningTokens
            + $luckyDrawTokens
            + $referralEarningTokens
            + $proMembershipTokens
            + $speedBoosterTokens
            + $miningBoosterTokens
            + $taskEarnedTokens
            + $weeklyStreakTokens
            + $monthlyStreakTokens;
        $currentWeeklyStreak = $user->last_checkin_date
            && \Illuminate\Support\Carbon::parse($user->last_checkin_date)->startOfDay()->greaterThanOrEqualTo(now()->startOfDay()->subDay())
                ? (int) ($user->current_streak ?? 0)
                : 0;
        $activeMembership = $memberships->first(fn ($membership) => $membership->starts_at?->lte(now())
            && (!$membership->expires_at || $membership->expires_at->gt(now())));
        $isMining = (bool) ($user->mining_started_at
            && ($activeMembership || ($user->mining_ends_at && now()->lt($user->mining_ends_at))));
        $referrerAddress = $user->referred_by
            ? User::whereKey($user->referred_by)->value('zrk_address')
            : null;
        $miningUser = clone $user;
        $miningUser->pro_membership_id = $activeMembership?->id;

        return [
            'memberships' => $memberships,
            'activeMembership' => $activeMembership,
            'boosts' => $boosts,
            'speedBoosts' => $boosts->where('boost_type', 'booster'),
            'timeBoosts' => $boosts->where('boost_type', 'auto_mining'),
            'miningSpeed' => BoostController::miningPointsPerSecondForUser($miningUser),
            'miningDuration' => \App\Http\Controllers\User\MinerController::miningCycleDurationLabel($user),
            'currentMiningMultiplier' => BoostController::proMultiplierForUser($miningUser, $activeMembership ? (int) $activeMembership->plan_id : null),
            'isMining' => (bool) $isMining,
            'miningRemaining' => $isMining ? now()->diffInSeconds($user->mining_ends_at) : 0,
            'weeklyStreakClaims' => $weeklyStreakClaims,
            'currentWeeklyStreak' => $currentWeeklyStreak,
            'monthlyStreakHistory' => $monthlyStreakHistory,
            'referralsSent' => $referralsSent,
            'referredUsers' => $referredUsers,
            'totalTeam' => $totalTeam,
            'referrerAddress' => $referrerAddress,
            'referredBy' => ReferralHistory::where('referred_user_id', $user->id)->with('user')->latest()->get(),
            'luckyDraws' => $luckyDraws,
            'luckyWins' => $luckyWins,
            'luckyDrawEntryTokens' => $luckyDrawEntryTokens,
            'luckyDrawWonTokens' => $luckyDrawWonTokens,
            'luckyDrawTokens' => $luckyDrawTokens,
            'proMembershipTokens' => $proMembershipTokens,
            'speedBoosterTokens' => $speedBoosterTokens,
            'miningBoosterTokens' => $miningBoosterTokens,
            'taskEarnedTokens' => $taskEarnedTokens,
            'referralEarningTokens' => $referralEarningTokens,
            'totalTokensFromRequestedSources' => $totalTokensFromRequestedSources,
            'sentTransfers' => $sentTransfers,
            'receivedTransfers' => $receivedTransfers,
            'claimedWeeklyStreaks' => $weeklyStreakClaims->count(),
            'claimedMonthlyStreaks' => $monthlyStreakHistory->count(),
            'proMembershipCount' => $memberships->count(),
            'speedBoosterCount' => $boosts->where('boost_type', 'booster')->count(),
            'timeBoosterCount' => $boosts->where('boost_type', 'auto_mining')->count(),
            'proMembershipCount' => $memberships->count(),
            'weeklyStreakClaims' => $weeklyStreakClaims,
            'monthlyStreakHistory' => $monthlyStreakHistory,
            'referralsSent' => $referralsSent,
            'referredUsers' => $referredUsers,
            'referrerAddress' => $referrerAddress,
            'referredBy' => ReferralHistory::where('referred_user_id', $user->id)->with('user')->latest()->get(),
            'sentTransfers' => $sentTransfers,
            'receivedTransfers' => $receivedTransfers,
            'currentWeeklyStreak' => $currentWeeklyStreak,
            'claimedWeeklyStreaks' => $weeklyStreakClaims->count(),
            'claimedMonthlyStreaks' => $monthlyStreakHistory->count(),
            'miningTokens' => $miningTokens,
            'weeklyStreakTokens' => $weeklyStreakTokens,
            'monthlyStreakTokens' => $monthlyStreakTokens,
        ];
    }
}

