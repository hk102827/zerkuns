<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserPointAdjustment;
use App\Models\UserTokenTransfer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    public function show(): JsonResponse
    {
        $user = Auth::user()->fresh();
        app(MinerController::class)->creditElapsedMining($user);
        $user->refresh();
        $tokens = (int) $user->points;
        $sentTokens = (int) UserTokenTransfer::where('sender_id', $user->id)->sum('amount');
        $subtractedTokens = (int) UserPointAdjustment::where('user_id', $user->id)
                ->where('action', 'subtract')
                ->sum('amount');
        $rate = BoostController::miningPointsPerSecondForUser($user);
        $isMining = $user->mining_started_at
            && (!$user->mining_ends_at || now()->lt($user->mining_ends_at));
        $creditUntil = $user->mining_ends_at ? now()->min($user->mining_ends_at) : now();
        $pendingSeconds = $isMining && $user->mining_last_credited_at
            ? max(0, $user->mining_last_credited_at->diffInSeconds($creditUntil))
            : 0;
        $liveMining = (float) ($user->mining_fractional_points ?? 0) + ($pendingSeconds * $rate);
        $liveMinedTokens = (float) ($user->total_mined_tokens ?? 0)
            + (float) ($user->mining_fractional_points ?? 0)
            + ($pendingSeconds * $rate);
        $liveTokens = MinerController::dashboardBalanceForUser($user);
        $liveMining = round($liveTokens - $tokens, 12);
        $totalEarning = $liveTokens + $sentTokens + $subtractedTokens;

        return response()
            ->json([
                'points' => $tokens,
                'tokens' => $tokens,
                'live_points' => round($liveTokens, 12),
                'live_mining' => round($liveMining, 12),
                'total_mined_tokens' => round($liveMinedTokens, 12),
                'total_earning' => round($totalEarning, 12),
            ])
            ->header('Cache-Control', 'private, no-store, no-cache, must-revalidate');
    }
}
