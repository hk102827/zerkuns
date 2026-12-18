<?php

namespace App\Services;

class TokenRewardCalculator
{
    public function calculate(float|string $amount, float|string $tokenPrice): int
    {
        $amountCents = (int) round((float) $amount * 100);
        $tokenPriceUnits = (int) round((float) $tokenPrice * 10_000_000_000);

        if ($amountCents <= 0 || $tokenPriceUnits <= 0) {
            return 0;
        }

        return intdiv($amountCents * 10_000_000_000, 100 * $tokenPriceUnits);
    }
}
