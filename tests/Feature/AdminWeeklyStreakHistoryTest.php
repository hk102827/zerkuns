<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\UserWeeklyStreakClaim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWeeklyStreakHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_weekly_streak_history_lists_claim_details_and_all_time_totals(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create([
            'name' => 'Weekly Winner',
            'email' => 'weekly@example.com',
        ]);
        UserWeeklyStreakClaim::create([
            'user_id' => $user->id,
            'streak_day' => 7,
            'bonus_hours' => 2,
            'claimed_at' => '2026-11-23 09:00:00',
        ]);
        UserWeeklyStreakClaim::create([
            'user_id' => $user->id,
            'streak_day' => 14,
            'bonus_hours' => 2,
            'claimed_at' => '2026-11-24 09:00:00',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.weekly-streak'))
            ->assertOk()
            ->assertSee('Weekly Streak History')
            ->assertSee('Total Claimed Weekly Streaks')
            ->assertSee('2')
            ->assertSee('Mining Hours Added')
            ->assertSee('4')
            ->assertSee('Weekly Winner')
            ->assertSee('weekly@example.com')
            ->assertSee('Completed 7 consecutive days')
            ->assertSee('Week 2')
            ->assertSee('23 Nov 2026');
    }
}
