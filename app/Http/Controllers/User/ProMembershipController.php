<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProMembership;
use App\Services\TokenRewardCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProMembershipController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $plans = ProMembership::plans();
        $tokenPrice = config('zrk.premium_token_price');
        $planTokenRewards = [];
        if ($tokenPrice && (float) $tokenPrice > 0) {
            $calculator = app(TokenRewardCalculator::class);
            foreach ($plans as $planId => $plan) {
                $planTokenRewards[$planId] = $calculator->calculate($plan['price'], $tokenPrice);
            }
        }
        return view('user.pro-membership', [
            'user' => $user,
            'plans' => $plans,
            'planTokenRewards' => $planTokenRewards,
        ]);
    }

    public function history()
    {
        $memberships = ProMembership::where('user_id', Auth::id())
            ->latest('starts_at')
            ->latest('id')
            ->paginate(15);

        return view('user.pro-membership-history', compact('memberships'));
    }

    public function purchase(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'integer', 'between:1,12'],
        ]);
        $planId = (int) $validated['plan_id'];
        $plan = ProMembership::plans()[$planId];

        return redirect()->route('user.crypto.deposit', [
            'amount' => $plan['price'],
            'purpose' => 'pro_membership',
            'purpose_id' => $planId,
        ]);
    }
}
