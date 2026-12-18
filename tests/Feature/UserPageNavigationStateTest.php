<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPageNavigationStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_reward_and_boost_pages_do_not_mark_more_as_active(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $this->actingAs($user);

        $moreNavLink = 'href="' . route('user.more') . '" class="bottom-nav-link active"';
        $pages = [
            [route('user.lucky-draw'), 'ZRK Lucky Draw'],
            [route('user.pro-membership'), 'Premium Membership'],
            [route('user.boost.time'), 'Time Bonus'],
            [route('user.boost.speed'), 'Mining Bonus'],
            [route('user.weekly-streak'), 'Weekly Streak'],
        ];

        foreach ($pages as [$url, $heading]) {
            $this->get($url)
                ->assertOk()
                ->assertSee($heading)
                ->assertDontSee($moreNavLink, false);
        }
    }

    public function test_lucky_draw_page_hides_winner_and_participant_sections(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.lucky-draw'))
            ->assertOk()
            ->assertSee('Your entry')
            ->assertSee('History')
            ->assertDontSee('Participants')
            ->assertDontSee('Your Draw Results');
    }
}
