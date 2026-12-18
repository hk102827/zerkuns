<?php

namespace Tests\Feature;

use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\CryptoPayment;
use App\Models\LuckyDrawWinner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyAndWinCashTest extends TestCase
{
    use RefreshDatabase;

    public function test_direct_payment_join_credits_tokens_without_deducting_account_balance(): void
    {
        $user = User::factory()->create([
            'points' => 7,
            'usdt_balance' => 20,
        ]);
        $draw = $this->activeDraw();

        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.join'))
            ->assertOk()
            ->assertJsonPath('success', false)
            ->assertJsonPath('redirect_url', route('user.crypto.deposit', [
                'amount' => 10,
                'purpose' => 'lucky_draw',
                'purpose_id' => $draw->id,
            ]));

        $this->confirmLuckyDrawPayment($user, $draw, 10);

        $this->assertSame(5007, (int) $user->fresh()->points);
        $this->assertEquals(20, $user->fresh()->usdt_balance);
        $this->assertSame(5000, (int) LuckyDrawParticipant::where('lucky_draw_id', $draw->id)->value('token_reward'));
    }

    public function test_purchase_is_available_without_database_token_price(): void
    {
        $user = User::factory()->create(['usdt_balance' => 20]);
        $draw = $this->activeDraw();

        $this->actingAs($user)
            ->get(route('user.lucky-draw'))
            ->assertOk()
            ->assertDontSee('Current ZRK price:')
            ->assertSee('5,000')
            ->assertSee('Buy ZRK &amp; Get a Draw Ticket', false)
            ->assertDontSee('ZRK purchase is unavailable')
            ->assertSee(route('user.crypto.deposit', [
                'amount' => 10,
                'purpose' => 'lucky_draw',
                'purpose_id' => $draw->id,
            ]));

        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.join'))
            ->assertOk()
            ->assertJsonPath('redirect_url', route('user.crypto.deposit', [
                'amount' => 10,
                'purpose' => 'lucky_draw',
                'purpose_id' => $draw->id,
            ]));

        $this->assertEquals(20, $user->fresh()->usdt_balance);
        $this->assertSame(0, LuckyDrawParticipant::where('lucky_draw_id', $draw->id)->count());
    }

    public function test_entry_works_without_any_account_usdt_balance(): void
    {
        $user = User::factory()->create([
            'points' => 7,
            'usdt_balance' => 9.99,
        ]);
        $draw = $this->activeDraw();

        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.join'))
            ->assertOk()
            ->assertJsonPath('success', false);
        $this->confirmLuckyDrawPayment($user, $draw, 10);

        $this->assertSame(5007, (int) $user->fresh()->points);
        $this->assertEquals(9.99, $user->fresh()->usdt_balance);
        $this->assertSame(1, LuckyDrawParticipant::count());
    }

    public function test_user_cannot_pay_for_a_second_entry_in_the_same_month(): void
    {
        $user = User::factory()->create(['usdt_balance' => 30]);
        $draw = $this->activeDraw();

        $this->confirmLuckyDrawPayment($user, $draw, 10);
        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.join'))
            ->assertBadRequest()
            ->assertJsonPath('success', false);

        $this->assertEquals(30, $user->fresh()->usdt_balance);
        $this->assertSame(5000, (int) $user->fresh()->points);
        $this->assertSame(1, LuckyDrawParticipant::count());
    }

    public function test_lucky_draw_page_shows_product_name_and_token_conversion(): void
    {
        $user = User::factory()->create();
        $this->activeDraw();

        $this->actingAs($user)
            ->get(route('user.lucky-draw'))
            ->assertOk()
            ->assertSee('ZRK Lucky Draw')
            ->assertSee('5,000')
            ->assertDontSee('Current ZRK price:')
            ->assertSee('Buy ZRK &amp; Get a Draw Ticket', false)
            ->assertDontSee('Your Draw Results')
            ->assertDontSee('Participants');
    }

    public function test_opening_a_winner_box_credits_tokens_instead_of_usdt(): void
    {
        $user = User::factory()->create([
            'points' => 100,
            'usdt_balance' => 25,
        ]);
        $draw = $this->activeDraw();
        $winner = LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Gold Box',
            'prize_amount' => 100,
            'token_reward' => 400,
            'status' => 'unopened',
        ]);

        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.open'), ['winner_id' => $winner->id])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('tokens', 400);

        $this->assertSame(500, (int) $user->fresh()->points);
        $this->assertSame(25.0, (float) $user->fresh()->usdt_balance);
        $this->assertSame('opened', $winner->fresh()->status);

        $this->actingAs($user)
            ->postJson(route('user.lucky-draw.open'), ['winner_id' => $winner->id])
            ->assertBadRequest()
            ->assertJsonPath('success', false);

        $this->assertSame(500, (int) $user->fresh()->points);
    }

    private function confirmLuckyDrawPayment(User $user, LuckyDraw $draw, float $amount): void
    {
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => $amount,
            'usd_amount' => $amount,
            'wallet_address' => 'TEST_ADDRESS',
            'tx_hash' => null,
            'purpose' => 'lucky_draw',
            'purpose_id' => $draw->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->postJson(route('user.crypto.confirm'), [
                'payment_id' => $payment->id,
                'tx_hash' => 'test_transaction_hash',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    private function activeDraw(): LuckyDraw
    {
        return LuckyDraw::create([
            'title' => 'Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'active',
        ]);
    }
}
