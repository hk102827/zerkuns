<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\LuckyDrawEntry;
use App\Models\CryptoPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLuckyDrawInvestmentHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_investment_history_shows_zrk_addresses_win_tokens_and_active_or_win_status(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $winner = User::factory()->create(['name' => 'Lucky Winner', 'email' => 'winner@example.com']);
        $activeUser = User::factory()->create(['name' => 'Active Entrant', 'email' => 'active@example.com']);
        $payment = CryptoPayment::create([
            'user_id' => $activeUser->id,
            'coin' => 'USDT',
            'network' => 'TRC20',
            'amount' => 10,
            'usd_amount' => 10,
            'wallet_address' => 'TEST',
            'purpose' => 'lucky_draw',
            'purpose_id' => 1,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        LuckyDrawEntry::create([
            'user_id' => $activeUser->id,
            'entry_payment_id' => $payment->id,
            'token_reward' => 40,
            'is_active' => true,
            'entered_at' => now(),
        ]);
        $draw = LuckyDraw::create([
            'title' => 'November Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'completed',
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $winner->id,
            'token_reward' => 40,
            'status' => 'selected',
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $activeUser->id,
            'token_reward' => 40,
            'status' => 'pending',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $winner->id,
            'box_title' => 'Lucky Draw Prize',
            'prize_amount' => 125,
            'token_reward' => 250,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.lucky-draw-participants-history'))
            ->assertOk()
            ->assertSee('ZRK Address')
            ->assertSee($winner->zrk_address)
            ->assertSee($activeUser->zrk_address)
            ->assertSee('Win Amount')
            ->assertSee('250.00000 ZRK')
            ->assertSee('Lucky Winner')
            ->assertSee('Active Entrant')
            ->assertSee('>Win</span>', false)
            ->assertSee('>Active</span>', false)
            ->assertSee('Total Participants')
            ->assertSee('Total Invested Amount')
            ->assertSee('$10.00000')
            ->assertDontSee('Entry ZRK Purchased')
            ->assertSee('Active Participants')
            ->assertSee('Total Winners')
            ->assertDontSee('Draw Month');
    }
}
