<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawWinner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLuckyDrawWinnerHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_lucky_draw_winner_history(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $user = User::factory()->create([
            'name' => 'Winner User',
            'email' => 'winner@example.com',
        ]);

        $draw = LuckyDraw::create([
            'title' => 'August Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-08',
            'status' => 'completed',
        ]);

        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Gold Box',
            'prize_amount' => 150,
            'token_reward' => 600,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get(route('admin.lucky-draw-winners'));

        $response->assertOk();
        $response->assertSee('Lucky Draw Winners History');
        $response->assertSee('Winner User');
        $response->assertSee('Gold Box');
        $response->assertSee('Total Winning ZRK Awarded');
        $response->assertSee('600');
        $response->assertSee('August Draw');
        $response->assertSee('Winning ZRK');
    }
}
