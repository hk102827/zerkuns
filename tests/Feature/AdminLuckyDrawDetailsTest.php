<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLuckyDrawDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_draw_list_links_to_draw_specific_participants_and_winners(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $draw = LuckyDraw::create([
            'title' => 'November Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-11',
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        $user = User::factory()->create(['name' => 'Draw Participant']);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'token_reward' => 40,
            'status' => 'selected',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Lucky Draw Prize',
            'prize_amount' => 100,
            'token_reward' => 400,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.lucky-draws'))
            ->assertOk()
            ->assertSee('November Monthly Draw')
            ->assertSee('2026-11')
            ->assertSee(route('admin.lucky-draw-participants', $draw))
            ->assertSee(route('admin.lucky-draw-winners-detail', $draw));

        $this->get(route('admin.lucky-draw-participants', $draw))
            ->assertOk()
            ->assertSee('Draw Participant')
            ->assertSee('ZRK Address')
            ->assertSee($user->zrk_address);

        $this->get(route('admin.lucky-draw-winners-detail', $draw))
            ->assertOk()
            ->assertSee('Draw Participant')
            ->assertSee('400.00000 ZRK')
            ->assertSee('$100.00000 value');
    }
}
