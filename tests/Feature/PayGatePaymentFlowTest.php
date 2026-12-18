<?php

namespace Tests\Feature;

use App\Http\Controllers\User\BoostController;
use App\Models\CollaborationProject;
use App\Models\CryptoPayment;
use App\Models\LuckyDraw;
use App\Models\ProMembership;
use App\Models\ReferralHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PayGatePaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private int $walletCounter = 0;

    /** @var array<string, array{paid: bool, value: string}> */
    private array $statuses = [];

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        config([
            'services.paygate.base_url' => 'https://api.paygate.to',
            'services.paygate.wallets.USDT' => 'TPayoutWalletUsdtTrc20',
            'services.paygate.wallets.BTC' => 'bc1payoutwallet',
            'services.paygate.underpay_tolerance' => 0.01,
        ]);
    }

    private function fakeGateway(array $minimums = []): void
    {
        Http::fake(function ($request) use ($minimums) {
            $url = $request->url();
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $path = (string) parse_url($url, PHP_URL_PATH);

            if (str_ends_with($path, '/convert.php')) {
                return Http::response(['status' => 'success', 'value_coin' => (string) $query['value'], 'exchange_rate' => '1'], 200);
            }
            if ($path === '/crypto/info.php') {
                return Http::response([
                    'trc20' => ['usdt' => ['ticker' => 'usdt', 'minimum_transaction_coin' => $minimums['trc20/usdt'] ?? 1.0]],
                    'btc' => ['ticker' => 'btc', 'minimum_transaction_coin' => $minimums['btc'] ?? 0.0001],
                ], 200);
            }
            if (str_ends_with($path, '/wallet.php')) {
                $this->walletCounter++;

                return Http::response([
                    'address_in' => 'T-paygate-address-' . $this->walletCounter,
                    'callback_url' => $query['callback'],
                    'ipn_token' => 'ipn-token-' . $this->walletCounter,
                ], 200);
            }
            if ($path === '/crypto/payment-status.php') {
                $state = $this->statuses[$query['ipn_token']] ?? ['paid' => false, 'value' => '0'];

                return Http::response([
                    'status' => $state['paid'] ? 'paid' : 'unpaid',
                    'value_coin' => $state['value'],
                    'txid_in' => $state['paid'] ? 'tx-in-' . $query['ipn_token'] : '',
                    'txid_out' => '',
                    'coin' => $state['coin'] ?? 'trc20_usdt',
                ], 200);
            }

            return Http::response([], 404);
        });
    }

    private function markPaid(CryptoPayment $payment, ?string $value = null, ?string $coin = null): void
    {
        $this->statuses[$payment->gateway_ipn_token] = [
            'paid' => true,
            'value' => $value ?? (string) $payment->gateway_pay_amount,
            'coin' => $coin ?? 'trc20_usdt',
        ];
    }

    private function callbackUrl(CryptoPayment $payment, array $extra = []): string
    {
        return route('user.crypto.ipn', array_merge([
            'order' => $payment->id,
            'ref' => $payment->gateway_payment_id,
        ], $extra));
    }

    private function createDeposit(User $user, float $usd = 12.5): CryptoPayment
    {
        $response = $this->actingAs($user)->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => $usd,
            'purpose' => 'deposit',
        ])->assertOk();

        return CryptoPayment::findOrFail($response->json('payment.id'));
    }

    public function test_checkout_creates_a_paygate_address_with_a_unique_callback(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => 12.50,
            'purpose' => 'deposit',
        ])->assertOk()
            ->assertJsonPath('payment.amount', '12.5')
            ->assertJsonPath('payment.wallet_address', 'T-paygate-address-1');

        $payment = CryptoPayment::findOrFail($response->json('payment.id'));
        $this->assertSame('pending', $payment->status);
        $this->assertSame('ipn-token-1', $payment->gateway_ipn_token);
        $this->assertSame(32, strlen($payment->gateway_payment_id));

        Http::assertSent(function ($request) use ($payment) {
            if (!str_ends_with((string) parse_url($request->url(), PHP_URL_PATH), '/crypto/trc20/usdt/wallet.php')) {
                return false;
            }
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            parse_str((string) parse_url($query['callback'], PHP_URL_QUERY), $callback);

            return $query['address'] === 'TPayoutWalletUsdtTrc20'
                && (string) $callback['order'] === (string) $payment->id
                && $callback['ref'] === $payment->gateway_payment_id;
        });
    }

    public function test_unconfigured_coin_is_rejected_and_not_listed(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);

        $this->assertSame(['USDT', 'BTC'], array_keys(CryptoPayment::availableCoins()));

        $this->actingAs($user)->postJson(route('user.crypto.pay'), [
            'coin' => 'SOL',
            'usd_amount' => 12.50,
            'purpose' => 'deposit',
        ])->assertStatus(503);

        $this->assertDatabaseCount('crypto_payments', 0);
    }

    public function test_amount_below_the_paygate_minimum_is_rejected_with_a_clear_message(): void
    {
        $this->fakeGateway(['trc20/usdt' => 13.3]);
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => 5,
            'purpose' => 'deposit',
        ])->assertStatus(502)
            ->assertJsonPath('success', false);

        Http::assertNotSent(fn ($request) => str_ends_with((string) parse_url($request->url(), PHP_URL_PATH), '/wallet.php'));
    }

    public function test_all_purchase_categories_are_fulfilled_once_after_a_verified_callback(): void
    {
        $referrer = User::factory()->create(['is_active' => true, 'points' => 0]);
        $user = User::factory()->create(['is_active' => true, 'referred_by' => $referrer->id]);
        $project = CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Paid collaboration',
            'description' => 'A collaboration project description.',
            'offer_details' => 'A clear collaboration offer.',
            'contact_details' => 'user@example.com',
            'status' => 'awaiting_payment',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
        ]);
        $draw = LuckyDraw::create([
            'title' => 'Token Lucky Draw',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'active',
        ]);
        $this->fakeGateway();

        $purchases = [
            ['purpose' => 'pro_membership', 'purpose_id' => 1, 'usd_amount' => ProMembership::plans()[1]['price']],
            ['purpose' => 'boost', 'purpose_id' => 1, 'usd_amount' => BoostController::BOOSTERS[1]['usdt_price']],
            ['purpose' => 'time_boost', 'purpose_id' => 1, 'usd_amount' => BoostController::TIME_BOOSTERS[1]['usdt_price']],
            ['purpose' => 'collaboration_request', 'purpose_id' => $project->id, 'usd_amount' => CollaborationProject::SUBMISSION_FEE],
            ['purpose' => 'lucky_draw', 'purpose_id' => $draw->id, 'usd_amount' => $draw->entry_fee],
        ];

        $payments = [];
        foreach ($purchases as $purchase) {
            $response = $this->actingAs($user)->postJson(route('user.crypto.pay'), array_merge(['coin' => 'USDT'], $purchase))
                ->assertOk()->assertJsonPath('success', true);
            $payments[] = CryptoPayment::findOrFail($response->json('payment.id'));
        }

        // Re-submitting the same purchase reuses the pending payment instead of creating another address.
        $this->postJson(route('user.crypto.pay'), array_merge(['coin' => 'USDT'], $purchases[0]))
            ->assertOk()->assertJsonPath('payment.id', $payments[0]->id);
        $this->assertCount(5, CryptoPayment::all());

        foreach ($payments as $payment) {
            $this->markPaid($payment);
            $this->get($this->callbackUrl($payment, ['value_coin' => (string) $payment->gateway_pay_amount, 'coin' => 'trc20_usdt']))
                ->assertOk()->assertSee('ok');
            // PayGate.to may repeat a callback: it must not apply the purchase twice.
            $this->get($this->callbackUrl($payment))->assertOk()->assertSee('ok');
        }

        $this->assertDatabaseHas('pro_memberships', ['user_id' => $user->id, 'plan_id' => 1]);
        $this->assertSame(1, \App\Models\ProMembership::where('user_id', $user->id)->count());
        $this->assertDatabaseHas('user_boosts', ['user_id' => $user->id, 'boost_type' => 'booster', 'boost_id' => 1]);
        $this->assertDatabaseHas('user_boosts', ['user_id' => $user->id, 'boost_type' => 'auto_mining', 'boost_id' => 1]);
        $this->assertDatabaseHas('collaboration_projects', ['id' => $project->id, 'status' => 'pending']);
        $this->assertDatabaseHas('lucky_draw_entries', [
            'user_id' => $user->id,
            'token_reward' => 5000,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('lucky_draw_participants', [
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'token_reward' => 5000,
        ]);
        $this->assertSame(5, CryptoPayment::where('status', 'paid')->count());
        $this->assertEqualsWithDelta((int) $user->fresh()->points * 0.1, (float) $referrer->fresh()->referral_earnings, 0.001);
        $this->assertSame(1, ReferralHistory::where('user_id', $referrer->id)->where('referred_user_id', $user->id)->count());
    }

    public function test_forged_callbacks_cannot_mark_a_payment_paid(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);
        $payment = $this->createDeposit($user);

        // Wrong secret reference.
        $this->get(route('user.crypto.ipn', ['order' => $payment->id, 'ref' => str_repeat('a', 32)]))->assertNotFound();
        // Missing parameters.
        $this->get(route('user.crypto.ipn'))->assertStatus(422);
        // Correct reference but PayGate.to still reports the address as unpaid.
        $this->get($this->callbackUrl($payment, ['value_coin' => '999', 'coin' => 'trc20_usdt']))->assertStatus(422);

        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_underpaid_or_wrong_coin_payments_are_not_applied(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);

        $underpaid = $this->createDeposit($user, 20);
        $this->markPaid($underpaid, '10');
        $this->get($this->callbackUrl($underpaid))->assertStatus(422);
        $this->assertSame('failed', $underpaid->fresh()->status);

        $wrongCoin = $this->createDeposit($user, 20);
        $this->markPaid($wrongCoin, null, 'trc20_usdd');
        $this->get($this->callbackUrl($wrongCoin))->assertStatus(422);
        $this->assertSame('failed', $wrongCoin->fresh()->status);
    }

    public function test_confirm_endpoint_reports_waiting_then_paid_and_never_trusts_the_browser(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);
        $payment = $this->createDeposit($user);

        $this->actingAs($user)->postJson(route('user.crypto.confirm'), ['payment_id' => $payment->id, 'status' => 'paid', 'paid' => true])
            ->assertStatus(202)->assertJsonPath('paid', false)->assertJsonPath('status', 'waiting');
        $this->assertSame('pending', $payment->fresh()->status);

        Cache::flush(); // let the 30 second provider-check throttle pass
        $this->markPaid($payment);
        $this->actingAs($user)->postJson(route('user.crypto.confirm'), ['payment_id' => $payment->id])
            ->assertOk()->assertJsonPath('paid', true);
        $this->assertSame('paid', $payment->fresh()->status);
    }

    public function test_unpaid_payment_expires_after_the_window_and_late_payment_is_still_applied_once(): void
    {
        $this->fakeGateway();
        $user = User::factory()->create(['is_active' => true]);
        $payment = $this->createDeposit($user);
        $payment->forceFill(['created_at' => now()->subHours(5)])->save();

        $this->actingAs($user)->postJson(route('user.crypto.confirm'), ['payment_id' => $payment->id])
            ->assertStatus(202)->assertJsonPath('status', 'expired');
        $this->assertSame('expired', $payment->fresh()->status);

        $this->markPaid($payment);
        $this->get($this->callbackUrl($payment))->assertOk();
        $this->assertSame('paid', $payment->fresh()->status);
        $this->get($this->callbackUrl($payment))->assertOk();
        $this->assertSame(1, CryptoPayment::where('status', 'paid')->count());
    }
}
