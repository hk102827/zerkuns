<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SpecialAd;
use App\Models\UserPointAdjustment;
use App\Models\UserTokenTransfer;
use App\Models\UserSpecialAdCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $user->recordMiningActivity();
        $user = $user->fresh();

        $miningRate = BoostController::miningPointsPerSecondForUser($user);

        $completedSpecialAdIds = UserSpecialAdCompletion::where('user_id', $user->id)->pluck('special_ad_id');
        $specialAd = SpecialAd::where('status', 'active')
            ->whereNotIn('id', $completedSpecialAdIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();
        $currentMiningTime = MinerController::miningCycleDurationLabel($user);
        $sentTokens = (int) UserTokenTransfer::where('sender_id', $user->id)->sum('amount');
        $subtractedTokens = (int) UserPointAdjustment::where('user_id', $user->id)
            ->where('action', 'subtract')
            ->sum('amount');
        $totalEarning = (int) $user->points + $sentTokens + $subtractedTokens;

        return view('user.dashboard', compact(
            'user',
            'miningRate',
            'specialAd',
            'currentMiningTime',
            'totalEarning'
        ));
    }

}
