<?php

namespace Tests\Feature;

use App\Http\Controllers\User\BoostController;
use App\Models\CryptoPayment;
use App\Models\ProMembership;
use App\Models\TokenDetail;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MonthlyAutoMiningTest extends TestCase
{
    use RefreshDatabase;

    public function test_time_package_prices_and_all_add_one_zrk_per_second(): void
    {
        $this->assertSame(
            [10.0, 15.0, 20.0, 25.0, 30.0, 35.0, 40.0, 50.0, 60.0, 70.0, 85.0, 100.0],
            array_column(BoostController::TIME_BOOSTERS, 'usdt_price')
        );
        $this->assertSame(
            array_fill(0, 12, 1),
            array_column(BoostController::TIME_BOOSTERS, 'point_bonus')
        );
    }

    public function test_each_time_plan_starts_a_calendar_month_mining_cycle(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);

        foreach (BoostController::TIME_BOOSTERS as $planId => $plan) {
            $user = User::factory()->create();
            UserBoost::create([
                'user_id' => $user->id,
                'boost_type' => 'auto_mining',
                'boost_id' => $planId,
                'name' => $plan['name'],
                'description' => $plan['desc'],
                'purchased_price' => $plan['usdt_price'],
            ]);

            $expectedEnd = $startedAt->copy()->addMonthsNoOverflow($planId);

            $this->actingAs($user)
                ->postJson(route('user.miner.start'))
                ->assertOk()
                ->assertJsonPath('active', true)
                ->assertJsonPath('cycle_label', $planId . ' ' . ($planId === 1 ? 'month' : 'months'))
                ->assertJsonPath('duration', (int) $startedAt->diffInSeconds($expectedEnd))
                ->assertJsonPath('points_per_second', 2);

            $this->assertSame(
                $expectedEnd->toDateTimeString(),
                Carbon::parse($user->fresh()->mining_ends_at)->toDateTimeString()
            );
        }
    }

    public function test_refresh_and_repeated_start_keep_the_same_active_mining_cycle(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create();

        $initial = $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('active', true);

        $freshUser = $user->fresh();
        $originalStart = $freshUser->mining_started_at->toDateTimeString();
        $originalEnd = $freshUser->mining_ends_at->toDateTimeString();

        $this->travel(1)->hour();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('mining_started_at', $freshUser->mining_started_at->toIso8601String())
            ->assertJsonPath('live_mining', 0.25)
            ->assertJsonPath('duration', 24 * 60 * 60);

        $this->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('duration', 24 * 60 * 60);

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true);

        $freshUser = $user->fresh();
        $this->assertSame($originalStart, $freshUser->mining_started_at->toDateTimeString());
        $this->assertSame($originalEnd, $freshUser->mining_ends_at->toDateTimeString());
    }

    public function test_refresh_preserves_active_membership_mining_cycle_timestamps(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create();
        $membership = ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 30,
            'token_reward' => 120,
            'starts_at' => $startedAt,
            'expires_at' => $startedAt->copy()->addMonthNoOverflow(),
        ]);
        $user->forceFill([
            'pro_membership_id' => $membership->id,
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $membership->expires_at,
        ])->save();

        $this->travel(1)->hour();

        $this->actingAs($user)
            ->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true);

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true);

        $freshUser = $user->fresh();
        $this->assertSame($startedAt->toDateTimeString(), $freshUser->mining_started_at->toDateTimeString());
        $this->assertSame($membership->expires_at->toDateTimeString(), $freshUser->mining_ends_at->toDateTimeString());
    }

    public function test_mining_runs_and_accrues_points_without_user_visiting_during_the_cycle(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create();
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => BoostController::TIME_BOOSTERS[1]['name'],
            'description' => BoostController::TIME_BOOSTERS[1]['desc'],
            'purchased_price' => BoostController::TIME_BOOSTERS[1]['usdt_price'],
        ]);

        $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 2);

        $this->travel(15)->days();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('points', 15 * 24 * 60 * 60 * 2);

        $this->assertSame(15 * 24 * 60 * 60, (int) $user->fresh()->total_clicks);
    }

    public function test_users_without_time_plans_mine_30_zrk_during_a_24_hour_cycle(): void
    {
        $this->travelTo(Carbon::parse('2025-01-31 12:00:00'));
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('duration', 24 * 60 * 60)
            ->assertJsonPath('cycle_label', '24-hour')
            ->assertJsonPath('points_per_day', 30)
            ->assertJsonPath('points_per_second', 0.000347222222);

        $this->travel(24)->hours();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', false)
            ->assertJsonPath('points', 30)
            ->assertJsonPath('total_mined_tokens', 30);

        $this->assertSame(24 * 60 * 60, (int) $user->fresh()->total_clicks);
    }

    public function test_confirming_a_time_plan_extends_an_active_cycle_from_the_activation_time(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        TokenDetail::create([
            'price' => '10.00000000',
            'official_launch_date' => $startedAt->toDateString(),
        ]);
        $user = User::factory()->create();
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'amount' => 10,
            'usd_amount' => 10,
            'purpose' => 'time_boost',
            'purpose_id' => 1,
            'status' => 'pending',
        ]);
        $this->enableVerifiedPayment($payment);

        $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('cycle_label', '24-hour');

        $this->travel(60)->minutes();
        $activatedAt = now()->startOfSecond();

        $this->postJson(route('user.crypto.confirm'), [
            'payment_id' => $payment->id,
            'tx_hash' => 'monthly-plan-test-hash',
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertSame(1, (int) UserBoost::where('user_id', $user->id)->value('token_reward'));
        $this->assertSame(60 * 60 + 1, (int) $user->fresh()->points);

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('cycle_label', '1 month')
            ->assertJsonPath('points_per_second', 2)
            ->assertJsonPath('remaining', (int) $activatedAt->diffInSeconds($activatedAt->copy()->addMonthsNoOverflow(1)));

        $this->assertSame(
            $activatedAt->copy()->addMonthsNoOverflow(1)->toDateTimeString(),
            Carbon::parse($user->fresh()->mining_ends_at)->toDateTimeString()
        );
        $this->assertSame(60 * 60 + 1, (int) $user->fresh()->points);
    }

    public function test_confirming_a_time_plan_starts_auto_mining_for_an_inactive_user(): void
    {
        $this->travelTo(Carbon::parse('2025-01-31 12:00:00'));
        TokenDetail::create([
            'price' => '10.00000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $user = User::factory()->create();
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'amount' => 10,
            'usd_amount' => 10,
            'purpose' => 'time_boost',
            'purpose_id' => 1,
            'status' => 'pending',
        ]);
        $this->enableVerifiedPayment($payment);

        $this->actingAs($user)
            ->postJson(route('user.crypto.confirm'), [
                'payment_id' => $payment->id,
                'tx_hash' => 'auto-start-time-plan-test',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('cycle_label', '1 month')
            ->assertJsonPath('points_per_second', 2);

        $this->assertNotNull($user->fresh()->mining_started_at);
        $this->assertSame(1, (int) $user->fresh()->points);
    }

    public function test_time_booster_purchase_credits_package_specific_tokens(): void
    {
        $user = User::factory()->create(['points' => 12]);
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'amount' => 15,
            'usd_amount' => 15,
            'purpose' => 'time_boost',
            'purpose_id' => 2,
            'status' => 'pending',
        ]);
        $this->enableVerifiedPayment($payment);

        $this->actingAs($user)
            ->postJson(route('user.crypto.confirm'), [
                'payment_id' => $payment->id,
                'tx_hash' => 'time-plan-token-test',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('token_reward', 60)
            ->assertJsonPath('new_points', 72);

        $this->assertSame(72, (int) $user->fresh()->points);
        $this->assertSame(60, (int) UserBoost::where('user_id', $user->id)->value('token_reward'));
        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('cycle_label', '2 months')
            ->assertJsonPath('points_per_second', 2);
    }

    public function test_existing_active_hourly_boost_cycle_is_extended_to_its_monthly_plan(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create([
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $startedAt->copy()->addHours(3),
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => BoostController::TIME_BOOSTERS[1]['name'],
            'description' => 'Legacy hourly benefit',
            'purchased_price' => BoostController::TIME_BOOSTERS[1]['usdt_price'],
        ]);

        $this->travel(60)->minutes();

        $this->actingAs($user)
            ->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('cycle_label', '1 month');

        $this->assertSame(
            $startedAt->copy()->addMonthsNoOverflow(1)->toDateTimeString(),
            Carbon::parse($user->fresh()->mining_ends_at)->toDateTimeString()
        );
        $this->assertSame(2 * 60 * 60, (int) $user->fresh()->points);
    }

    public function test_confirming_speed_boost_adds_two_hours_to_an_active_cycle(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        TokenDetail::create([
            'price' => '15.00000000',
            'official_launch_date' => $startedAt->toDateString(),
        ]);
        $user = User::factory()->create([
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $startedAt->copy()->addHours(2),
        ]);
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'amount' => 15,
            'usd_amount' => 15,
            'purpose' => 'boost',
            'purpose_id' => 1,
            'status' => 'pending',
        ]);
        $this->enableVerifiedPayment($payment);

        $this->actingAs($user)
            ->postJson(route('user.crypto.confirm'), [
                'payment_id' => $payment->id,
                'tx_hash' => 'speed-time-bonus-test',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame(
            $startedAt->copy()->addHours(4)->toDateTimeString(),
            $user->fresh()->mining_ends_at->toDateTimeString()
        );
    }

    private function enableVerifiedPayment(CryptoPayment $payment): void
    {
        config([
            'services.paygate.base_url' => 'https://api.paygate.to',
            'services.paygate.wallets.USDT' => 'TEST_WALLET',
            'services.paygate.underpay_tolerance' => 0.01,
        ]);
        $payment->update([
            'gateway_payment_id' => 'mining-payment-' . $payment->id,
            'gateway_pay_amount' => (float) $payment->usd_amount,
            'gateway_ipn_token' => 'mining-token-' . $payment->id,
            'wallet_address' => 'TEST_ADDRESS',
        ]);
        Http::fake(fn () => Http::response([
            'status' => 'paid',
            'value_coin' => (string) $payment->usd_amount,
            'txid_in' => 'test_transaction_hash',
            'coin' => 'trc20_usdt',
        ], 200));
    }
}
