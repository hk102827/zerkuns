<?php

namespace Tests\Feature;

use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\CryptoPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LuckyDrawHistoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_lucky_draw_page_advertises_the_updated_prize_range(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.lucky-draw'))
            ->assertOk()
            ->assertSee(route('user.lucky-draw.history'))
            ->assertSee(route('user.lucky-draw.my-history'))
            ->assertSee(route('user.lucky-draw.information'))
            ->assertSee('Lucky Draw information')
            ->assertSee('Your History')
            ->assertSee('ZRK worth $200–$500 USDT')
            ->assertSee('Winners receive $200–$500 USDT worth of ZRK')
            ->assertDontSee('Current ZRK price:')
            ->assertSee('5,000')
            ->assertDontSee('5,000.00000')
            ->assertDontSee('Your entry</div>')
            ->assertSee('Your entry date')
            ->assertSee('Total participants')
            ->assertSeeInOrder(['Your History', 'Your entry date', 'Total participants'])
            ->assertDontSee('10.00000 USDT')
            ->assertDontSee('0.00200 USDT')
            ->assertDontSee('ZRK purchase is unavailable');
    }

    public function test_lucky_draw_stats_show_entry_date_and_current_draw_participant_count(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::create(2026, 12, 15, 12));
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $draw = app(\App\Services\MonthlyLuckyDrawService::class)
            ->createDrawForMonth(now()->format('Y-m'));
        LuckyDrawEntry::create([
            'user_id' => $user->id,
            'token_reward' => 5000,
            'is_active' => true,
            'entered_at' => now()->copy()->subDays(3),
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'token_reward' => 5000,
            'status' => 'pending',
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $otherUser->id,
            'token_reward' => 5000,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get(route('user.lucky-draw'))
            ->assertOk()
            ->assertSee('Your entry')
            ->assertSee('Your entry date')
            ->assertSee('12 Dec 2026')
            ->assertSee('Total participants')
            ->assertSee('2');
    }

    public function test_lucky_draw_information_page_shows_complete_rules(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.lucky-draw.information'))
            ->assertOk()
            ->assertSee('ZRK Monthly Lucky Draw')
            ->assertSee('How to Enter')
            ->assertSee('$10.00000 USDT')
            ->assertSee('Total Winners')
            ->assertSee('$200.00000')
            ->assertSee('$500.00000')
            ->assertSee('Rollover')
            ->assertSee('Previous Winners')
            ->assertSee(route('user.lucky-draw'));
    }

    public function test_history_shows_monthly_totals_and_prizes_without_participant_names(): void
    {
        $viewer = User::factory()->create();
        $winner = User::factory()->create(['name' => 'Monthly Winner Name']);
        $participant = User::factory()->create(['name' => 'Private Participant Name']);
        $draw = LuckyDraw::create([
            'title' => 'November Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        foreach ([$winner, $participant] as $user) {
            LuckyDrawParticipant::create([
                'lucky_draw_id' => $draw->id,
                'user_id' => $user->id,
                'token_reward' => 100,
                'status' => $user->id === $winner->id ? 'selected' : 'pending',
            ]);
        }

        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $winner->id,
            'box_title' => 'Lucky Draw Prize',
            'prize_amount' => 125,
            'token_reward' => 1250,
            'status' => 'confirmed',
        ]);

        $this->actingAs($viewer)
            ->get(route('user.lucky-draw.history'))
            ->assertOk()
            ->assertSee('ZRK Lucky Draw History')
            ->assertSee('November 2026 Lucky Draw')
            ->assertSee('Total participants')
            ->assertSee('2')
            ->assertSee('Winners this month')
            ->assertSee('Monthly Winner Name')
            ->assertSee('1,250.00000 ZRK')
            ->assertSee('$125.00000 value')
            ->assertDontSee('Private Participant Name');
    }

    public function test_personal_history_shows_only_own_entry_winner_and_payment_details(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $draw = LuckyDraw::create([
            'title' => 'November Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'token_reward' => 5000,
            'status' => 'selected',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Lucky Draw Prize',
            'prize_amount' => 250,
            'token_reward' => 125000,
            'status' => 'confirmed',
            'opened_at' => now(),
        ]);
        CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => 10,
            'usd_amount' => 10,
            'wallet_address' => 'TEST_WALLET',
            'tx_hash' => 'MY_LUCKY_DRAW_TX',
            'purpose' => 'lucky_draw',
            'purpose_id' => $draw->id,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $otherDraw = LuckyDraw::create([
            'title' => 'Other User Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-10',
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $otherDraw->id,
            'user_id' => $otherUser->id,
            'token_reward' => 5000,
            'status' => 'pending',
        ]);
        CryptoPayment::create([
            'user_id' => $otherUser->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => 10,
            'usd_amount' => 10,
            'wallet_address' => 'OTHER_WALLET',
            'tx_hash' => 'PRIVATE_OTHER_TX',
            'purpose' => 'lucky_draw',
            'purpose_id' => $otherDraw->id,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.lucky-draw.my-history'))
            ->assertOk()
            ->assertSee('Your Lucky Draw History')
            ->assertSee('November 2026')
            ->assertSee('Join date')
            ->assertSee('Current status')
            ->assertSee('Winner — prize credited')
            ->assertSee('Winner date')
            ->assertSee('Winning amount')
            ->assertSee('$250.00 USDT')
            ->assertSee('125,000.00000 ZRK')
            ->assertSee('Payment details')
            ->assertSee('USDT · TRC20')
            ->assertSee('MY_LUCKY_DRAW_TX')
            ->assertDontSee('PRIVATE_OTHER_TX')
            ->assertDontSee('Other User Draw');
    }

    public function test_old_winners_url_redirects_to_the_new_history_url(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.lucky-draw.winners'))
            ->assertRedirect(route('user.lucky-draw.history'));
    }
}
