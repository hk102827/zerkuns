<?php

namespace Tests\Feature;

use App\Models\CryptoPayment;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\User;
use App\Services\MonthlyLuckyDrawService;
use App\Services\TokenRewardCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyLuckyDrawServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_draw_selects_rounded_up_five_percent_and_credits_random_prizes(): void
    {
        $referrer = User::factory()->create(['points' => 0]);
        $draw = LuckyDraw::create([
            'title' => 'November Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'active',
        ]);
        for ($index = 0; $index < 21; $index++) {
            $user = User::factory()->create(['points' => 0, 'referred_by' => $referrer->id]);
            LuckyDrawEntry::create([
                'user_id' => $user->id,
                'token_reward' => 100,
                'is_active' => true,
                'entered_at' => now(),
            ]);
            LuckyDrawParticipant::create([
                'lucky_draw_id' => $draw->id,
                'user_id' => $user->id,
                'token_reward' => 100,
                'status' => 'pending',
            ]);
        }

        $winnerCount = app(MonthlyLuckyDrawService::class)->settleDraw($draw);
        $winners = LuckyDrawWinner::where('lucky_draw_id', $draw->id)->get();

        $this->assertSame(2, $winnerCount);
        $this->assertCount(2, $winners);
        $this->assertCount(2, $winners->pluck('user_id')->unique());
        foreach ($winners as $winner) {
            $this->assertGreaterThanOrEqual(200, (float) $winner->prize_amount);
            $this->assertLessThanOrEqual(500, (float) $winner->prize_amount);
            $this->assertSame(
                app(TokenRewardCalculator::class)->calculate((float) $winner->prize_amount, config('zrk.premium_token_price')),
                (int) $winner->token_reward
            );
            $this->assertSame((int) $winner->token_reward, (int) $winner->user->points);
        }

        $this->assertSame(2, LuckyDrawParticipant::where('lucky_draw_id', $draw->id)->where('status', 'selected')->count());
        $winningRewards = (int) $winners->sum('token_reward');
        $this->assertEquals($winningRewards * 0.1, (float) $referrer->fresh()->referral_earnings);
        $this->assertSame(19, LuckyDrawEntry::where('is_active', true)->count());
        $this->assertSame('completed', $draw->fresh()->status);
    }

    public function test_previous_winner_can_buy_a_fresh_entry_and_join_the_new_month(): void
    {
        $user = User::factory()->create();
        $previousDraw = LuckyDraw::create([
            'title' => 'Previous Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-10',
            'status' => 'completed',
        ]);
        $oldPayment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => 10,
            'usd_amount' => 10,
            'purpose' => 'lucky_draw',
            'purpose_id' => $previousDraw->id,
            'status' => 'paid',
        ]);
        $entry = LuckyDrawEntry::create([
            'user_id' => $user->id,
            'entry_payment_id' => $oldPayment->id,
            'token_reward' => 100,
            'is_active' => false,
            'entered_at' => now()->subMonth(),
            'won_at' => now()->subMonth(),
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $previousDraw->id,
            'user_id' => $user->id,
            'box_title' => 'Lucky Draw Prize',
            'prize_amount' => 100,
            'token_reward' => 1000,
            'status' => 'confirmed',
        ]);

        $month = now()->format('Y-m');
        $currentDraw = app(MonthlyLuckyDrawService::class)->createDrawForMonth($month);
        $newPayment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => 10,
            'usd_amount' => 10,
            'purpose' => 'lucky_draw',
            'purpose_id' => $currentDraw->id,
            'status' => 'paid',
        ]);

        $reactivated = app(MonthlyLuckyDrawService::class)->enroll($user->id, $newPayment->id, 100);

        $this->assertSame($entry->id, $reactivated->id);
        $this->assertTrue($reactivated->is_active);
        $this->assertSame($newPayment->id, $reactivated->entry_payment_id);
        $this->assertNull($reactivated->won_at);
        $this->assertDatabaseHas('lucky_draw_participants', [
            'lucky_draw_id' => $currentDraw->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        $this->assertSame(1, LuckyDrawWinner::where('user_id', $user->id)->count());
    }

    public function test_non_winner_stays_active_and_is_carried_into_the_next_month(): void
    {
        $draw = LuckyDraw::create([
            'title' => 'November Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'active',
        ]);
        for ($index = 0; $index < 21; $index++) {
            $user = User::factory()->create(['points' => 0]);
            LuckyDrawEntry::create([
                'user_id' => $user->id,
                'token_reward' => 100,
                'is_active' => true,
                'entered_at' => now(),
            ]);
            LuckyDrawParticipant::create([
                'lucky_draw_id' => $draw->id,
                'user_id' => $user->id,
                'token_reward' => 100,
                'status' => 'pending',
            ]);
        }

        app(MonthlyLuckyDrawService::class)->settleDraw($draw);

        $entry = LuckyDrawEntry::where('is_active', true)->firstOrFail();

        $nextMonthDraw = app(MonthlyLuckyDrawService::class)->createDrawForMonth(now()->addMonth()->format('Y-m'));

        $this->assertDatabaseHas('lucky_draw_participants', [
            'lucky_draw_id' => $nextMonthDraw->id,
            'user_id' => $entry->user_id,
            'status' => 'pending',
        ]);
    }
}
