<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ReferralHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Generate referral code if not exists
        if (empty($user->referral_code)) {
            $user->referral_code = strtoupper(substr(md5($user->id . '-' . $user->email), 0, 8));
            $user->save();
        }

        // Referral link
        $referralLink = route('register') . '?ref=' . $user->referral_code;

        $levelOneIds = User::where('referred_by', $user->id)->pluck('id');
        $levelTwoIds = $levelOneIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelOneIds)->pluck('id');
        $levelThreeIds = $levelTwoIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelTwoIds)->pluck('id');
        $levelOneReferrals = $levelOneIds->count();
        $levelTwoReferrals = $levelTwoIds->count();
        $levelThreeReferrals = $levelThreeIds->count();
        $totalReferrals = $levelOneReferrals + $levelTwoReferrals + $levelThreeReferrals;

        // Total commission earned
        $totalCommission = ReferralHistory::where('user_id', $user->id)->sum('commission');
        $commissionByLevel = ReferralHistory::where('user_id', $user->id)
            ->selectRaw('level, SUM(commission) as total_commission')
            ->groupBy('level')
            ->pluck('total_commission', 'level');

        // Referral history
        $history = ReferralHistory::where('user_id', $user->id)
            ->with('referredUser')
            ->orderByDesc('created_at')
            ->get();
        $historyByLevel = $history->groupBy('level');
        $referralLevels = [
            1 => ['rate' => 10, 'referrals' => $levelOneReferrals],
            2 => ['rate' => 5, 'referrals' => $levelTwoReferrals],
            3 => ['rate' => 1, 'referrals' => $levelThreeReferrals],
        ];

        foreach ($referralLevels as $level => &$details) {
            $details['commission'] = (float) ($commissionByLevel[$level] ?? 0);
            $details['history'] = $historyByLevel->get($level, collect());
        }
        unset($details);

        return view('user.refer', [
            'user' => $user,
            'referralLink' => $referralLink,
            'totalReferrals' => $totalReferrals,
            'levelOneReferrals' => $levelOneReferrals,
            'levelTwoReferrals' => $levelTwoReferrals,
            'levelThreeReferrals' => $levelThreeReferrals,
            'totalCommission' => $totalCommission,
            'referralLevels' => $referralLevels,
            'history' => $history,
        ]);
    }
}
