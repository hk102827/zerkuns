<?php

namespace Tests\Feature;

use App\Models\ProMembership;
use App\Models\Admin;
use App\Models\CryptoPayment;
use App\Models\TokenDetail;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProMembershipTest extends TestCase
{
    use RefreshDatabase;

    private bool $payGateFaked = false;

    public function test_more_page_does_not_link_to_pro_membership(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $this->actingAs($user)
            ->get(route('user.more'))
            ->assertOk()
            ->assertDontSee('Pro Membership')
            ->assertDontSee(route('user.pro-membership'));

        $response = $this->get(route('user.pro-membership'))
            ->assertOk()
            ->assertSee('Essential')
            ->assertSee('Infinity')
            ->assertSee('ZRK purchase')
            ->assertSee('Bonus')
            ->assertSee('+120 ZRK / 24 hours for one month')
            ->assertSee('+1 month auto-mining')
            ->assertDontSee('>Premium</h2>', false)
            ->assertSee('Buy Now')
            ->assertSee('linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff)', false)
            ->assertSee('30 USDT')
            ->assertSee('Premium Membership')
            ->assertDontSee('Pro Essential Active')
            ->assertDontSee('Current mining rate:')
            ->assertSee('+1 month auto-mining')
            ->assertDontSee('Lifetime · automatic mining included')
            ->assertDontSee('Lifetime plan price includes the premium speed plan and $1 membership fee. No separate time booster.')
            ->assertDontSee('Tokens included')
            ->assertDontSee('Token price unavailable')
            ->assertDontSee('Time boost')
            ->assertDontSee('months ·')
            ->assertDontSee('ZRK/sec');

        $this->assertSame(12, substr_count($response->getContent(), 'Buy ZRK worth'));
        $plans = ProMembership::plans();
        $this->assertCount(12, $plans);
        $prices = [30, 35, 50, 65, 80, 100, 125, 150, 180, 220, 260, 300];
        foreach ($plans as $planId => $plan) {
            $this->assertSame((float) $prices[$planId - 1], $plan['price']);
            $this->assertFalse($plan['lifetime']);
            $this->assertSame(1, $plan['duration_months']);
            $this->assertSame($planId * 120, $plan['daily_bonus']);
            $this->assertSame(1, $plan['speed_multiplier']);
        }
    }

    public function test_user_can_view_only_their_own_pro_plan_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);
        $membership = ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 30,
            'token_reward' => 120,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addYear(),
        ]);
        ProMembership::create([
            'user_id' => $otherUser->id,
            'plan_id' => 2,
            'price_paid' => 31,
            'token_reward' => 124,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addYear(),
        ]);

        $this->actingAs($user)
            ->get(route('user.pro-membership'))
            ->assertOk()
            ->assertSee(route('user.pro-membership.history'));

        $this->get(route('user.pro-membership.history'))
            ->assertOk()
            ->assertSee('Expires')
            ->assertSee('Pro Essential')
            ->assertSee('$30.00000')
            ->assertSee('Bought ZRK')
            ->assertSee('120.00000 ZRK')
            ->assertSee('Active')
            ->assertDontSee('Pro Bronze')
            ->assertDontSee('$31.00000');
    }

    public function test_pro_purchase_redirects_to_direct_payment_and_starts_auto_mining_after_confirmation(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 100]);

        $this->actingAs($user)
            ->post(route('user.pro-membership.purchase'), ['plan_id' => 1])
            ->assertRedirect(route('user.crypto.deposit', [
                'amount' => 30,
                'purpose' => 'pro_membership',
                'purpose_id' => 1,
            ]));

        $this->confirmProPayment($user, 1, 30);

        $membership = ProMembership::where('user_id', $user->id)->firstOrFail();
        $this->assertSame($startedAt->copy()->addMonthNoOverflow()->toDateTimeString(), $membership->expires_at->toDateTimeString());
        $this->assertSame(100.0, (float) $user->fresh()->usdt_balance);
        $this->assertSame(15000, (int) $user->fresh()->points);
        $this->assertSame(15000, (int) $membership->token_reward);
        $this->assertSame($membership->id, $user->fresh()->pro_membership_id);
        $this->assertSame($membership->expires_at->toDateTimeString(), $user->fresh()->mining_ends_at->toDateTimeString());
        $this->assertNotNull($user->fresh()->mining_started_at);

        $response = $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->assertJsonPath('cycle_label', '1 month')
            ->assertJsonPath('lifetime', false);
        $this->assertEqualsWithDelta(150 / 86400, $response->json('points_per_second'), 1.0e-15);

        $this->get(route('user.pro-membership'))
            ->assertOk()
            ->assertSee('+120.00000 ZRK / 24 hours for one month');
    }

    public function test_existing_one_year_membership_credits_its_configured_daily_bonus_until_expiry(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 100]);
        $membership = ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 30,
            'token_reward' => 0,
            'starts_at' => $startedAt,
            'expires_at' => $startedAt->copy()->addYear(),
        ]);
        $user->forceFill([
            'pro_membership_id' => $membership->id,
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $membership->expires_at,
        ])->save();
        $this->actingAs($user);

        $this->travel(365)->days();

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', false)
            ->assertJsonPath('points', 365 * 150);

        $this->assertNull($user->fresh()->mining_started_at);
        $this->assertNull($user->fresh()->pro_membership_id);
    }

    public function test_new_pro_membership_expires_after_one_month(): void
    {
        $startedAt = Carbon::parse('2025-01-31 12:00:00');
        $this->travelTo($startedAt);
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 100]);
        $this->actingAs($user)
            ->post(route('user.pro-membership.purchase'), ['plan_id' => 1])
            ->assertRedirect();
        $this->confirmProPayment($user, 1, 30);

        $this->travel(400)->days();

        $membership = ProMembership::where('user_id', $user->id)->firstOrFail();
        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('active', false)
            ->assertJsonPath('cycle_label', '24-hour')
            ->assertJsonPath('lifetime', false)
            ->assertJsonPath('points', 28 * 150 + 15000);

        $this->assertNull($user->fresh()->pro_membership_id);
        $this->assertSame($startedAt->copy()->addMonthNoOverflow()->toDateTimeString(), $membership->expires_at->toDateTimeString());
    }

    public function test_user_can_buy_another_pro_plan_while_membership_is_active(): void
    {
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 500]);
        $this->actingAs($user)
            ->post(route('user.pro-membership.purchase'), ['plan_id' => 1])
            ->assertRedirect();
        $this->confirmProPayment($user, 1, 30);

        $this->post(route('user.pro-membership.purchase'), ['plan_id' => 2])
            ->assertRedirect(route('user.crypto.deposit', [
                'amount' => 35,
                'purpose' => 'pro_membership',
                'purpose_id' => 2,
            ]));

        $this->confirmProPayment($user, 2, 35);

        $this->assertDatabaseCount('pro_memberships', 2);
        $this->assertDatabaseHas('pro_memberships', ['user_id' => $user->id, 'plan_id' => 2]);
        $this->assertSame(500.0, (float) $user->fresh()->usdt_balance);
    }

    public function test_purchase_does_not_require_account_balance_and_is_visible_in_admin_history(): void
    {
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 20]);
        $this->actingAs($user)
            ->post(route('user.pro-membership.purchase'), ['plan_id' => 1])
            ->assertRedirect();
        $this->confirmProPayment($user, 1, 30);

        $this->assertDatabaseCount('pro_memberships', 1);
        $this->assertSame(20.0, (float) $user->fresh()->usdt_balance);

        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.pro-membership-history'))
            ->assertOk()
            ->assertSee('Pro Membership History');
    }

    public function test_pro_purchase_uses_fixed_premium_price_to_award_tokens(): void
    {
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 100]);

        $this->actingAs($user)
            ->get(route('user.pro-membership'))
            ->assertOk()
            ->assertSee('ZRK purchase')
            ->assertSee('Buy Now')
            ->assertDontSee('Buy 120 ZRK');

        $this->post(route('user.pro-membership.purchase'), ['plan_id' => 1])
            ->assertRedirect(route('user.crypto.deposit', [
                'amount' => 30,
                'purpose' => 'pro_membership',
                'purpose_id' => 1,
            ]));
        $this->confirmProPayment($user, 1, 30);

        $this->assertDatabaseHas('pro_memberships', [
            'user_id' => $user->id,
            'plan_id' => 1,
            'token_reward' => 15000,
        ]);
        $this->assertSame(15000, (int) $user->fresh()->points);
        $this->assertSame(100.0, (float) $user->fresh()->usdt_balance);
        $this->assertDatabaseCount('pro_memberships', 1);
    }

    public function test_pro_purchase_adds_the_daily_zrk_bonus_under_the_current_rate_multiplier(): void
    {
        $this->createTokenPrice();
        $user = User::factory()->create(['is_active' => true, 'usdt_balance' => 100]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Lightning Tap',
            'description' => '+2 ZRK/sec',
        ]);

        $this->assertSame(4 * (30 / 86400), \App\Http\Controllers\User\BoostController::miningPointsPerSecondForUser($user));
        $this->actingAs($user)
            ->get(route('user.pro-membership'))
            ->assertOk()
            ->assertSee('Bronze')
            ->assertSee('+240.00000 ZRK / 24 hours for one month')
            ->assertDontSee('Lifetime plan price includes');

        $this->post(route('user.pro-membership.purchase'), ['plan_id' => 2])
            ->assertRedirect();
        $this->confirmProPayment($user, 2, 35);

        $this->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('points_per_second', 4 * (270 / 86400));
    }

    private function confirmProPayment(User $user, int $planId, float $amount): void
    {
        config([
            'services.paygate.base_url' => 'https://api.paygate.to',
            'services.paygate.wallets.USDT' => 'TEST_WALLET',
            'services.paygate.underpay_tolerance' => 0.01,
        ]);
        $transactionHash = 'test_transaction_hash_' . $planId;
        if (!$this->payGateFaked) {
            Http::fake(function ($request) {
                parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
                preg_match('/-(\d+)-(\d+)$/', (string) ($query['ipn_token'] ?? ''), $matches);
                $planId = (int) ($matches[2] ?? 0);
                $planPrice = ProMembership::plans()[$planId]['price'] ?? 0;

                return Http::response([
                    'status' => 'paid',
                    'value_coin' => (string) $planPrice,
                    'txid_in' => 'test_transaction_hash_' . $planId,
                    'txid_out' => '',
                    'coin' => 'trc20_usdt',
                ], 200);
            });
            $this->payGateFaked = true;
        }

        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => $amount,
            'usd_amount' => $amount,
            'gateway_payment_id' => 'test-payment-' . $user->id . '-' . $planId,
            'gateway_pay_amount' => $amount,
            'gateway_ipn_token' => 'test-token-' . $user->id . '-' . $planId,
            'wallet_address' => 'TEST_ADDRESS',
            'tx_hash' => null,
            'purpose' => 'pro_membership',
            'purpose_id' => $planId,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('user.crypto.confirm'), [
                'payment_id' => $payment->id,
                'tx_hash' => $transactionHash,
            ]);

        $this->assertSame(200, $response->status(), $response->getContent());
        $response->assertJsonPath('success', true);
    }

    private function createTokenPrice(): void
    {
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
    }
}
