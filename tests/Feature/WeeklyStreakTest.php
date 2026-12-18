<?php

namespace Tests\Feature;

use App\Models\StreakCheckin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeeklyStreakTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_daily_visit_automatically_records_a_streak_without_awarding_zrk(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 0]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->get(route('user.dashboard'))->assertOk();

        $checkin = StreakCheckin::where('user_id', $user->id)
            ->whereDate('checkin_date', today()->toDateString())
            ->firstOrFail();
        $this->assertSame(1, (int) $checkin->day_of_week);
        $this->assertSame(0, (int) $checkin->reward_points);
        $this->assertSame(1, (int) $user->fresh()->current_streak);
        $this->assertSame(0, (int) $user->fresh()->points);
    }

    public function test_daily_authenticated_visits_increment_the_streak_only_once(): void
    {
        $yesterday = today()->subDay()->toDateString();
        $user = User::factory()->create([
            'is_active' => true,
            'points' => 0,
            'current_streak' => 1,
            'last_checkin_date' => $yesterday,
        ]);
        StreakCheckin::create([
            'user_id' => $user->id,
            'checkin_date' => $yesterday,
            'day_of_week' => 1,
            'reward_points' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('user.weekly-streak'))
            ->assertOk()
            ->assertSee('2/7')
            ->assertSee('Claimed streaks')
            ->assertSee('Current mining time')
            ->assertSee('Streak reward')
            ->assertDontSee('🔥')
            ->assertDontSee('Check in for today')
            ->assertDontSee('checkinBtn', false);

        $this->get(route('user.dashboard'))->assertOk();
        $this->get(route('user.weekly-streak'))->assertOk();
        $this->postJson('/user/streak/checkin')
            ->assertOk()
            ->assertJsonPath('current_streak', 2);

        $this->assertSame(2, StreakCheckin::where('user_id', $user->id)->count());
        $this->assertSame(2, (int) $user->fresh()->current_streak);
        $this->assertSame(0, (int) $user->fresh()->points);
    }

    public function test_a_missed_day_automatically_restarts_streak_on_the_next_visit(): void
    {
        $twoDaysAgo = today()->subDays(2)->toDateString();
        $user = User::factory()->create([
            'is_active' => true,
            'points' => 30,
            'current_streak' => 2,
            'last_checkin_date' => $twoDaysAgo,
            'weekly_streak_claimed_weeks' => 2,
        ]);
        StreakCheckin::create([
            'user_id' => $user->id,
            'checkin_date' => $twoDaysAgo,
            'day_of_week' => 2,
            'reward_points' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('user.weekly-streak'))
            ->assertOk()
            ->assertSee('1/7')
            ->assertSee('Claimed streaks');

        $this->assertSame(1, (int) $user->fresh()->current_streak);
        $this->assertSame(0, (int) $user->fresh()->weekly_streak_claimed_weeks);
        $this->assertSame(30, (int) $user->fresh()->points);
        $checkin = StreakCheckin::where('user_id', $user->id)
            ->whereDate('checkin_date', today()->toDateString())
            ->firstOrFail();
        $this->assertSame(1, (int) $checkin->day_of_week);
        $this->assertSame(0, (int) $checkin->reward_points);
    }

    public function test_week_seven_awards_100_zrk_and_mining_time_and_each_claim_requires_another_week(): void
    {
        $yesterday = today()->subDay()->toDateString();
        $user = User::factory()->create([
            'is_active' => true,
            'points' => 0,
            'current_streak' => 6,
            'last_checkin_date' => $yesterday,
            'mining_started_at' => now()->subMinutes(10),
            'mining_last_credited_at' => now()->subMinutes(10),
            'mining_ends_at' => now()->addHour(),
        ]);
        StreakCheckin::create([
            'user_id' => $user->id,
            'checkin_date' => $yesterday,
            'day_of_week' => 6,
            'reward_points' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('user.weekly-streak'))
            ->assertOk()
            ->assertSee('7/7')
            ->assertSee('Claim weekly reward (100 ZRK)');

        $originalMiningEnd = $user->fresh()->mining_ends_at->copy();
        $this->post('/user/streak/claim-weekly-bonus')
            ->assertRedirect(route('user.weekly-streak'));

        $this->assertDatabaseHas('user_weekly_streak_claims', [
            'user_id' => $user->id,
            'streak_day' => 7,
            'bonus_hours' => 0,
        ]);
        $this->assertSame(0, (int) $user->fresh()->weekly_streak_bonus_hours);
        $this->assertSame(1, (int) $user->fresh()->weekly_streak_claimed_weeks);
        $this->assertSame(100, (int) $user->fresh()->points);
        $this->assertDatabaseHas('user_weekly_streak_claims', [
            'user_id' => $user->id,
            'reward_points' => 100,
        ]);
        $this->get(route('user.weekly-streak'))
            ->assertOk()
            ->assertSee('7/7')
            ->assertSee('Complete the next 7 consecutive days to unlock your reward');
        $this->post('/user/streak/claim-weekly-bonus')->assertSessionHas('error');

        $user->forceFill([
            'current_streak' => 14,
            'last_checkin_date' => today()->toDateString(),
        ])->save();
        $this->post('/user/streak/claim-weekly-bonus')->assertRedirect(route('user.weekly-streak'));
        $this->assertSame(0, (int) $user->fresh()->weekly_streak_bonus_hours);
        $this->assertSame(200, (int) $user->fresh()->points);
    }

    public function test_legacy_streak_url_redirects_to_the_weekly_streak_url(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get('/user/more/streak')
            ->assertRedirect(route('user.weekly-streak'));
    }
}
