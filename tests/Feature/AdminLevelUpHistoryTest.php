<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\UserLevelUpHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLevelUpHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_monthly_streak_history(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'mining_level' => 4,
        ]);

        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 3,
            'new_level' => 4,
            'claim_type' => 'monthly_streak',
            'claimed_at' => now(),
        ]);
        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 2,
            'new_level' => 3,
            'claimed_at' => now()->subDay(),
        ]);
        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 4,
            'new_level' => 5,
            'claim_type' => 'monthly_streak',
            'claimed_at' => now()->subDays(2),
        ]);
        $secondUser = User::factory()->create(['name' => 'Jane Doe']);
        UserLevelUpHistory::create([
            'user_id' => $secondUser->id,
            'old_level' => 0,
            'new_level' => 1,
            'claim_type' => 'monthly_streak',
            'claimed_at' => now()->subDays(3),
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get(route('admin.level-up-history'));

        $response->assertOk();
        $response->assertViewIs('admin.monthly-streak-history');
        $response->assertViewHas('totalMonthlyStreaks', 3);
        $response->assertViewHas('totalMonthlyStreakUsers', 2);
        $response->assertSee('Monthly Streak History');
        $response->assertSee('John Doe');
        $response->assertSee('Jane Doe');
        $response->assertSee('Total Claimed Monthly Streaks');
        $response->assertSee('Users Who Completed Monthly Streak');
        $response->assertSee('2');
        $response->assertDontSee('Historical Level Up');
        $response->assertDontSee('Level 2');

        $this->get(route('admin.level-up-history', ['from' => now()->subDay()->toDateString(), 'to' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Claim date from')
            ->assertSee('Claim date to')
            ->assertDontSee('Jane Doe');
    }
}
