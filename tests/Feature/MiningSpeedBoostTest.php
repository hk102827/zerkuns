<?php

namespace Tests\Feature;

use App\Http\Controllers\User\BoostController;
use App\Models\User;
use App\Models\UserBoost;
use App\Models\TokenDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MiningSpeedBoostTest extends TestCase
{
    use RefreshDatabase;

    public function test_speed_package_prices_and_monthly_multipliers_match_the_package_list(): void
    {
        $this->assertSame(
            [15.0, 20.0, 25.0, 30.0, 40.0, 50.0, 60.0, 75.0, 90.0, 110.0, 130.0, 150.0],
            array_column(BoostController::BOOSTERS, 'usdt_price')
        );
        $this->assertSame(
            [4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26],
            array_column(BoostController::BOOSTERS, 'multiplier')
        );
    }

    public function test_each_speed_plan_multiplies_the_base_rate_for_its_active_month(): void
    {
        foreach (BoostController::BOOSTERS as $id => $plan) {
            $user = User::factory()->create();
            UserBoost::create([
                'user_id' => $user->id,
                'boost_type' => 'booster',
                'boost_id' => $id,
                'name' => $plan['name'],
                'description' => $plan['desc'],
                'purchased_price' => $plan['usdt_price'],
            ]);

            $this->actingAs($user)
                ->getJson(route('user.miner.status'))
                ->assertOk()
                ->assertJsonPath('points_per_second', (30 / 86400) * $plan['multiplier']);
        }
    }

    public function test_speed_multiplier_expires_after_one_month(): void
    {
        $startedAt = Carbon::parse('2026-12-14 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create();
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => BoostController::BOOSTERS[1]['name'],
            'purchased_price' => BoostController::BOOSTERS[1]['usdt_price'],
            'expires_at' => $startedAt->copy()->addMonthNoOverflow(),
        ]);

        $this->assertEqualsWithDelta(
            4 * (30 / 86400),
            BoostController::miningPointsPerSecondForUser($user),
            1.0e-15
        );

        $this->travel(1)->month();

        $this->assertEqualsWithDelta(
            30 / 86400,
            BoostController::miningPointsPerSecondForUser($user),
            1.0e-15
        );
    }

    public function test_active_premium_uses_the_highest_speed_multiplier_and_keeps_streak_bonus(): void
    {
        $user = User::factory()->create(['monthly_streak_bonus' => 3]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => BoostController::BOOSTERS[1]['name'],
            'purchased_price' => BoostController::BOOSTERS[1]['usdt_price'],
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 2,
            'name' => BoostController::BOOSTERS[2]['name'],
            'purchased_price' => BoostController::BOOSTERS[2]['usdt_price'],
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 2,
            'name' => BoostController::TIME_BOOSTERS[2]['name'],
            'purchased_price' => BoostController::TIME_BOOSTERS[2]['usdt_price'],
        ]);

        $this->actingAs($user)
            ->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 6 * (3 + (30 / 86400)));
    }

    public function test_speed_boost_is_used_when_crediting_elapsed_mining_time(): void
    {
        $user = User::factory()->create(['points' => 100]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => BoostController::BOOSTERS[1]['name'],
            'purchased_price' => BoostController::BOOSTERS[1]['usdt_price'],
        ]);
        $this->travelTo(now()->startOfSecond());

        $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 4 * (30 / 86400))
            ->assertJsonPath('duration', (int) now()->diffInSeconds(now()->copy()->addMonthNoOverflow()));

        $this->travel(3)->seconds();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('points', 100)
            ->assertJsonPath('live_points', round(100 + (3 * 4 * (30 / 86400)), 12));
    }

    public function test_speed_boost_only_applies_after_its_payment_is_confirmed(): void
    {
        $user = User::factory()->create(['points' => 100]);
        TokenDetail::create([
            'price' => '15.00000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $payment = \App\Models\CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'amount' => 15,
            'usd_amount' => 15,
            'purpose' => 'boost',
            'purpose_id' => 1,
            'status' => 'pending',
        ]);
        $this->enableVerifiedPayment($payment);
        $this->travelTo(now()->startOfSecond());

        $this->actingAs($user)
            ->postJson(route('user.miner.start'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 30 / 86400);

        $this->travel(10)->seconds();

        $this->postJson(route('user.crypto.confirm'), [
            'payment_id' => $payment->id,
            'tx_hash' => 'test-hash-123',
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertSame(101, (int) $user->fresh()->points);
        $this->assertSame(1, (int) UserBoost::where('user_id', $user->id)->value('token_reward'));

        $this->travel(3)->seconds();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 4 * (30 / 86400))
            ->assertJsonPath('points', 101);
    }

    public function test_speed_booster_packages_show_different_token_rewards_based_on_current_price(): void
    {
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('user.boost.speed'))
            ->assertOk()
            ->assertSee('15 USDT')
            ->assertSee('20 USDT')
            ->assertSee('4x mining rate for one month')
            ->assertSee('1 month auto-mining')
            ->assertDontSee('ZRK/sec')
            ->assertSee(route('user.crypto.deposit', ['amount' => 15, 'purpose' => 'boost', 'purpose_id' => 1]));
    }

    public function test_speed_booster_payment_uses_the_fixed_premium_token_price(): void
    {
        $user = User::factory()->create(['points' => 15]);
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $payment = \App\Models\CryptoPayment::create([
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
                'tx_hash' => 'speed-hash-123',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('token_reward', 7500)
            ->assertJsonPath('new_points', 7515);

        $this->assertSame(7515, (int) $user->fresh()->points);
        $this->assertSame(7500, (int) UserBoost::where('user_id', $user->id)->value('token_reward'));
    }

    public function test_speed_booster_payment_uses_fixed_price_without_a_database_token_price(): void
    {
        $user = User::factory()->create(['points' => 15]);
        $payment = \App\Models\CryptoPayment::create([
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
                'tx_hash' => 'speed-hash-456',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('token_reward', 7500)
            ->assertJsonPath('new_points', 7515);

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(7515, (int) $user->fresh()->points);
        $this->assertDatabaseCount('user_boosts', 1);
    }

    private function enableVerifiedPayment(\App\Models\CryptoPayment $payment): void
    {
        config([
            'services.paygate.base_url' => 'https://api.paygate.to',
            'services.paygate.wallets.USDT' => 'TEST_WALLET',
            'services.paygate.underpay_tolerance' => 0.01,
        ]);
        $payment->update([
            'gateway_payment_id' => 'speed-payment-' . $payment->id,
            'gateway_pay_amount' => (float) $payment->usd_amount,
            'gateway_ipn_token' => 'speed-token-' . $payment->id,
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
