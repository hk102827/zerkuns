<?php

namespace App\Services;

use App\Models\ReferralHistory;
use App\Models\User;

class ReferralCommissionService
{
    private const LEVEL_PERCENTAGES = [
        1 => 10,
        2 => 5,
        3 => 1,
    ];

    public function awardForMining(User $miner, int $minedPoints): void
    {
        $this->awardForEarning($miner, $minedPoints);
    }

    public function awardForEarning(User $earner, int $earnedPoints): void
    {
        $referrerId = $earner->referred_by;
        if (!$referrerId || $earnedPoints <= 0) {
            return;
        }

        foreach (self::LEVEL_PERCENTAGES as $level => $percentage) {
            $referrer = User::whereKey($referrerId)->lockForUpdate()->first();
            if (!$referrer) {
                break;
            }

            $commission = round($earnedPoints * $percentage / 100, 2);
            $previousEarnings = (float) $referrer->referral_earnings;
            $updatedEarnings = round($previousEarnings + $commission, 2);
            $wholePointsToCredit = (int) floor($updatedEarnings) - (int) floor($previousEarnings);

            $referrer->referral_earnings = $updatedEarnings;
            $referrer->points = (int) $referrer->points + $wholePointsToCredit;
            $referrer->save();

            $history = ReferralHistory::where('user_id', $referrer->id)
                ->where('referred_user_id', $earner->id)
                ->where('level', $level)
                ->lockForUpdate()
                ->first();

            if ($history) {
                $history->commission = round((float) $history->commission + $commission, 2);
                $history->save();
            } else {
                ReferralHistory::create([
                    'user_id' => $referrer->id,
                    'referred_user_id' => $earner->id,
                    'level' => $level,
                    'commission' => $commission,
                ]);
            }

            $referrerId = $referrer->referred_by;
            if (!$referrerId) {
                break;
            }
        }
    }
}
