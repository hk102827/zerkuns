<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserLevelUpHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserMonthlyStreakHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_streak_page_has_top_history_button_and_personal_claim_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);

        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 0,
            'new_level' => 1,
            'claim_type' => 'monthly_streak',
            'claimed_at' => '2026-11-30 09:00:00',
        ]);
        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 1,
            'new_level' => 2,
            'claim_type' => 'monthly_streak',
            'claimed_at' => '2026-12-01 09:00:00',
        ]);
        UserLevelUpHistory::create([
            'user_id' => $user->id,
            'old_level' => 2,
            'new_level' => 3,
            'claim_type' => 'historical_level_up',
            'claimed_at' => '2026-12-03 09:00:00',
        ]);
        UserLevelUpHistory::create([
            'user_id' => $otherUser->id,
            'old_level' => 8,
            'new_level' => 9,
            'claim_type' => 'monthly_streak',
            'claimed_at' => '2026-12-05 09:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('user.monthly-streak'))
            ->assertOk()
            ->assertSee(route('user.monthly-streak.history'))
            ->assertSee('History');

        $this->get(route('user.monthly-streak.history'))
            ->assertOk()
            ->assertSee('Monthly Streak History')
            ->assertSee('Rewards claimed')
            ->assertSee('Mining rate gained')
            ->assertSee('Monthly streak reward')
            ->assertSee('30 Nov 2026')
            ->assertSee('01 Dec 2026')
            ->assertSee('>2</div>', false)
            ->assertDontSee('+8.00000 → +9.00000 ZRK/sec')
            ->assertDontSee('05 Dec 2026');
    }
}
