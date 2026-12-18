<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiningLevelSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_level_up_page_displays_monthly_streak_progress_and_bonus(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'mining_level' => 2,
            'mining_active_days' => 8,
            'monthly_streak_bonus' => 3,
            'last_daily_visit_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/user/monthly-streak')
            ->assertOk()
            ->assertSee('Monthly Streak')
            ->assertSee('Claimed streaks')
            ->assertSee('Current mining rate')
            ->assertSee('0.00035 ZRK/sec')
            ->assertSee('Streak reward')
            ->assertSee('200 ZRK')
            ->assertSee('8/'.now()->daysInMonth)
            ->assertSee('Need '.now()->daysInMonth.' Active Days');
    }

    public function test_user_can_claim_monthly_streak_after_the_current_month_length_of_active_days(): void
    {
        $requiredDays = now()->daysInMonth;
        $user = User::factory()->create([
            'is_active' => true,
            'mining_level' => 1,
            'mining_active_days' => $requiredDays,
            'monthly_streak_bonus' => 0,
            'last_daily_visit_at' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/monthly-streak/claim');

        $response->assertRedirect('/user/monthly-streak');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'mining_level' => 1,
            'monthly_streak_bonus' => 0,
            'mining_active_days' => 0,
        ]);
        $this->assertSame(200, (int) $user->fresh()->points);
        $this->assertDatabaseHas('user_level_up_histories', [
            'user_id' => $user->id,
            'old_level' => 0,
            'new_level' => 0,
            'claim_type' => 'monthly_streak',
            'reward_points' => 200,
        ]);
    }

    public function test_monthly_streak_claim_adds_zrk_without_increasing_mining_speed(): void
    {
        $requiredDays = now()->daysInMonth;
        $user = User::factory()->create([
            'is_active' => true,
            'mining_level' => 12,
            'mining_active_days' => $requiredDays,
            'monthly_streak_bonus' => 12,
            'last_daily_visit_at' => now(),
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 2,
            'name' => 'Bronze Time Boost',
            'description' => '+2 points per second',
        ]);

        $this->actingAs($user)->post('/user/monthly-streak/claim')->assertRedirect('/user/monthly-streak');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'mining_level' => 12,
            'monthly_streak_bonus' => 12,
        ]);

            $response = $this->actingAs($user->fresh())->getJson('/user/miner/status')->assertOk();
            $this->assertEqualsWithDelta(2 * (30 / 86400), $response->json('points_per_second'), 1.0e-12);
    }

    public function test_monthly_streak_requirement_uses_february_length(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::create(2027, 2, 14, 12));
        $user = User::factory()->create([
            'is_active' => true,
            'mining_active_days' => 27,
            'last_daily_visit_at' => now(),
        ]);
        $this->actingAs($user)
            ->get('/user/monthly-streak')
            ->assertOk()
            ->assertSee('27/28')
            ->assertSee('Need 28 Active Days');
    }

    public function test_monthly_streak_requirement_uses_thirty_one_day_months(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::create(2026, 12, 14, 12));
        $user = User::factory()->create([
            'is_active' => true,
            'mining_active_days' => 30,
            'last_daily_visit_at' => now(),
        ]);
        $this->actingAs($user)
            ->get('/user/monthly-streak')
            ->assertOk()
            ->assertSee('30/31')
            ->assertSee('Need 31 Active Days');
    }

    public function test_monthly_streak_cannot_be_claimed_twice_for_the_same_streak(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'mining_active_days' => now()->daysInMonth,
            'monthly_streak_bonus' => 2,
            'last_daily_visit_at' => now(),
        ]);
        $this->actingAs($user);

        $this->post('/user/monthly-streak/claim')->assertRedirect('/user/monthly-streak');
        $this->post('/user/monthly-streak/claim')->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'monthly_streak_bonus' => 2,
            'mining_active_days' => 0,
        ]);
    }

    public function test_user_cannot_claim_after_a_missed_day(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'mining_level' => 2,
            'mining_active_days' => 10,
            'last_daily_visit_at' => now()->subDays(2),
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/monthly-streak/claim');

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'mining_level' => 2,
        ]);
    }

    public function test_mining_click_counts_as_one_active_day(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'mining_active_days' => 0,
            'last_daily_visit_at' => now()->subDays(2),
        ]);

        $user->recordMiningActivity();

        $this->assertSame(1, (int) $user->fresh()->mining_active_days);
        $this->assertSame(now()->toDateString(), $user->fresh()->last_daily_visit_at->toDateString());
    }

    public function test_removed_feature_pages_and_purchase_routes_return_not_found(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]));

        $this->get('/user/earn')->assertNotFound();
        $this->postJson('/user/invest/purchase', ['plan_id' => 1])->assertNotFound();
        $this->get('/user/vip-miner')->assertNotFound();
        $this->post('/user/vip-miner/purchase', ['level' => 1])->assertNotFound();
    }

    public function test_old_level_up_url_redirects_to_monthly_streak(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get('/user/level-up')
            ->assertRedirect('/user/monthly-streak');
    }
}
