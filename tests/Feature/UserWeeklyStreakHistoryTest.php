<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserWeeklyStreakClaim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserWeeklyStreakHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_weekly_streak_page_has_top_history_button_and_personal_claim_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);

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
            'claimed_at' => '2026-11-30 09:00:00',
        ]);
        UserWeeklyStreakClaim::create([
            'user_id' => $otherUser->id,
            'streak_day' => 7,
            'bonus_hours' => 2,
            'claimed_at' => '2026-12-01 09:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('user.weekly-streak'))
            ->assertOk()
            ->assertSee(route('user.weekly-streak.history'))
            ->assertSeeInOrder(['History', 'Weekly Streak']);

        $this->get(route('user.weekly-streak.history'))
            ->assertOk()
            ->assertSee('Weekly Streak History')
            ->assertSee('Rewards claimed')
            ->assertSee('Mining hours added')
            ->assertSee('Week 1 · 7 consecutive days')
            ->assertSee('Week 2 · 14 consecutive days')
            ->assertSee('23 Nov 2026')
            ->assertSee('30 Nov 2026')
            ->assertSee('>2</div>', false)
            ->assertSee('>4</div>', false)
            ->assertSee('Back to Weekly Streak')
            ->assertDontSee('Dec 2026');
    }
}
