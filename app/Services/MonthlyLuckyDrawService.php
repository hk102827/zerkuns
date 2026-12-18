<?php

namespace App\Services;

use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\PlatformNotification;
use App\Models\User;
use App\Services\ReferralCommissionService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MonthlyLuckyDrawService
{
    public const MIN_PRIZE_USDT = 200;
    public const MAX_PRIZE_USDT = 500;

    public function createDrawForMonth(string $month): LuckyDraw
    {
        $draw = DB::transaction(function () use ($month) {
            $draw = LuckyDraw::query()->where('draw_month', $month)->lockForUpdate()->first();
            if (!$draw) {
                $date = \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->startOfMonth();

                $draw = LuckyDraw::create([
                    'title' => 'ZRK Lucky Draw ' . $date->format('F Y'),
                    'entry_fee' => 10,
                    'draw_month' => $month,
                    'status' => 'active',
                ]);
            }

            $entries = LuckyDrawEntry::query()
                ->where('is_active', true)
                ->get();

            foreach ($entries as $entry) {
                LuckyDrawParticipant::firstOrCreate(
                    ['lucky_draw_id' => $draw->id, 'user_id' => $entry->user_id],
                    ['token_reward' => $entry->token_reward, 'status' => 'pending']
                );
            }

            return $draw;
        });

        return $draw;
    }

    public function enroll(int $userId, int $paymentId, int $tokenReward): LuckyDrawEntry
    {
        return DB::transaction(function () use ($userId, $paymentId, $tokenReward): LuckyDrawEntry {
            $existing = LuckyDrawEntry::query()->where('user_id', $userId)->lockForUpdate()->first();
            if ($existing) {
                if ($existing->is_active) {
                    throw new RuntimeException('Your lucky draw entry is already active.');
                }

                if (!LuckyDrawWinner::query()->where('user_id', $userId)->exists()) {
                    throw new RuntimeException('A new entry can only be purchased after winning a draw.');
                }

                $existing->update([
                    'entry_payment_id' => $paymentId,
                    'token_reward' => $tokenReward,
                    'is_active' => true,
                    'entered_at' => now(),
                    'won_at' => null,
                ]);

                $draw = $this->createDrawForMonth(now()->format('Y-m'));
                LuckyDrawParticipant::firstOrCreate(
                    ['lucky_draw_id' => $draw->id, 'user_id' => $userId],
                    ['token_reward' => $tokenReward, 'status' => 'pending']
                );

                return $existing->fresh();
            }

            $entry = LuckyDrawEntry::create([
                'user_id' => $userId,
                'entry_payment_id' => $paymentId,
                'token_reward' => $tokenReward,
                'is_active' => true,
                'entered_at' => now(),
            ]);

            $draw = $this->createDrawForMonth(now()->format('Y-m'));
            LuckyDrawParticipant::firstOrCreate(
                ['lucky_draw_id' => $draw->id, 'user_id' => $userId],
                ['token_reward' => $tokenReward, 'status' => 'pending']
            );

            return $entry;
        });
    }

    public function settleDraw(LuckyDraw $draw): int
    {
        return DB::transaction(function () use ($draw): int {
            $lockedDraw = LuckyDraw::query()->whereKey($draw->id)->lockForUpdate()->firstOrFail();
            if ($lockedDraw->status === 'completed') {
                return 0;
            }

            $drawParticipantIds = LuckyDrawParticipant::query()
                ->where('lucky_draw_id', $lockedDraw->id)
                ->select('user_id');
            $eligibleEntries = LuckyDrawEntry::query()
                ->where('is_active', true)
                ->whereIn('user_id', $drawParticipantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $tokenPrice = (float) config('zrk.premium_token_price');
            if ($eligibleEntries->isNotEmpty() && $tokenPrice <= 0) {
                throw new RuntimeException('The fixed ZRK price is unavailable for the monthly draw.');
            }

            $calculator = app(TokenRewardCalculator::class);
            $winnerCount = 0;
            $eligibleCount = $eligibleEntries->count();
            $winnerTarget = $eligibleCount > 0 ? min($eligibleCount, intdiv($eligibleCount + 19, 20)) : 0;
            $entriesToDraw = $eligibleEntries->all();

            for ($selected = 0; $selected < $winnerTarget; $selected++) {
                // Select without replacement so each eligible user can win at most once per draw.
                $entryIndex = random_int(0, count($entriesToDraw) - 1);
                $entry = $entriesToDraw[$entryIndex];
                array_splice($entriesToDraw, $entryIndex, 1);

                // Each winner receives a separate random whole-dollar prize in the $200-$500 range.
                $prizeAmount = random_int(self::MIN_PRIZE_USDT, self::MAX_PRIZE_USDT);
                $tokenReward = $calculator->calculate($prizeAmount, $tokenPrice);
                if ($tokenReward < 1) {
                    throw new RuntimeException('The current ZRK price cannot calculate at least one prize.');
                }
                $participant = LuckyDrawParticipant::firstOrCreate(
                    ['lucky_draw_id' => $lockedDraw->id, 'user_id' => $entry->user_id],
                    ['token_reward' => $entry->token_reward, 'status' => 'selected']
                );
                if (!$participant->wasRecentlyCreated) {
                    $participant->update(['status' => 'selected']);
                }

                $winner = LuckyDrawWinner::create([
                    'lucky_draw_id' => $lockedDraw->id,
                    'user_id' => $entry->user_id,
                    'box_title' => 'Lucky Draw Prize',
                    'prize_amount' => $prizeAmount,
                    'token_reward' => $tokenReward,
                    'status' => 'confirmed',
                    'opened_at' => now(),
                ]);

                $winnerUser = User::query()->whereKey($entry->user_id)->lockForUpdate()->firstOrFail();
                $winnerUser->points = (int) $winnerUser->points + $tokenReward;
                $winnerUser->save();
                app(ReferralCommissionService::class)->awardForEarning($winnerUser, $tokenReward);

                $entry->update(['is_active' => false, 'won_at' => now()]);
                PlatformNotification::create([
                    'user_id' => $entry->user_id,
                    'title' => 'You won the monthly ZRK Lucky Draw!',
                    'message' => 'Congratulations! You won $' . number_format($prizeAmount, 5) . ' worth of ZRK. ' . \App\Support\ZrkFormatter::format($tokenReward) . ' ZRK have been added to your balance at the fixed ZRK price.',
                ]);
                $winnerCount++;
            }

            // Winners must purchase a fresh entry; non-winners remain active for next month's draw.
            $lockedDraw->status = 'completed';
            $lockedDraw->completed_at = now();
            $lockedDraw->save();

            return $winnerCount;
        });
    }

    public function runMonthlyTasks(?\Illuminate\Support\Carbon $date = null): array
    {
        $date = ($date ?? now())->copy();
        $created = 0;
        $settled = 0;
        $settledDraws = 0;
        $currentMonth = $date->format('Y-m');

        // Catch up any month-end draw missed while the scheduler was unavailable.
        $overdueDraws = LuckyDraw::query()
            ->where('status', '!=', 'completed')
            ->where('draw_month', '<', $currentMonth)
            ->orderBy('draw_month')
            ->get();
        foreach ($overdueDraws as $draw) {
            $settled += $this->settleDraw($draw);
            $settledDraws++;
        }

        $before = LuckyDraw::query()->where('draw_month', $currentMonth)->exists();
        if ($date->day === 1 || !$before) {
            $this->createDrawForMonth($currentMonth);
            $created = $before ? 0 : 1;
        }

        if ($date->isLastOfMonth()) {
            $draw = LuckyDraw::query()->where('draw_month', $currentMonth)->first();
            if ($draw && $draw->status !== 'completed') {
                $settled += $this->settleDraw($draw);
                $settledDraws++;
            }
        }

        return ['created' => $created, 'winners' => $settled, 'settled_draws' => $settledDraws];
    }
}
