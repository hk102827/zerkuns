<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\User;
use App\Models\UserAdCompletion;
use App\Models\ReferralHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAdCompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_visiting_an_ad_task_claims_its_reward_once_and_shows_completed_state(): void
    {
        $referrer = User::factory()->create(['is_active' => true, 'points' => 0]);
        $user = User::factory()->create(['is_active' => true, 'points' => 10, 'referred_by' => $referrer->id]);
        $ad = Ad::create([
            'title' => 'Visit this task',
            'link' => 'https://example.com/task',
            'reward_points' => 25,
            'status' => 'active',
            'completion_mode' => 'click',
        ]);

        $this->actingAs($user)
            ->get(route('user.ads'))
            ->assertOk()
            ->assertSeeInOrder(['History', 'Available tasks'])
            ->assertSee('Visit this task')
            ->assertSee(route('user.ads.view', $ad), false)
            ->assertSee('View Ad');

        $this->postJson(route('user.ads.complete', $ad))->assertForbidden();
        $this->get(route('user.ads.view', $ad))->assertOk()->assertSee('Visit this task');
        $this->postJson(route('user.ads.complete', $ad))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('already_completed', false)
            ->assertJsonPath('reward_points', 25)
            ->assertJsonPath('points', 35);

        $this->assertSame(35, (int) $user->fresh()->points);
        $this->assertSame(2, (int) $referrer->fresh()->points);
        $this->assertEquals(2.5, (float) $referrer->fresh()->referral_earnings);
        $this->assertSame(1, ReferralHistory::where('user_id', $referrer->id)->count());
        $this->assertDatabaseHas('user_ad_completions', [
            'user_id' => $user->id,
            'ad_id' => $ad->id,
            'reward_points' => 25,
        ]);

        $this->postJson(route('user.ads.complete', $ad))
            ->assertOk()
            ->assertJsonPath('already_completed', true)
            ->assertJsonPath('reward_points', 0)
            ->assertJsonPath('points', 35);

        $this->assertSame(1, UserAdCompletion::where('user_id', $user->id)->where('ad_id', $ad->id)->count());
        $this->assertEquals(2.5, (float) $referrer->fresh()->referral_earnings);
        $this->get(route('user.ads'))
            ->assertOk()
            ->assertDontSee('Visit this task')
            ->assertDontSee(route('user.ads.view', $ad), false);

        $this->get(route('user.ads.history'))
            ->assertOk()
            ->assertSee('Visit this task')
            ->assertSee('+25.00000 ZRK');
    }

    public function test_task_view_embeds_supported_video_links_and_opens_other_links_externally(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $videoAd = Ad::create([
            'title' => 'Video task',
            'link' => 'https://youtu.be/example-video',
            'reward_points' => 10,
            'status' => 'active',
            'completion_mode' => 'click',
        ]);
        $pageAd = Ad::create([
            'title' => 'Short link task',
            'link' => 'https://bit.ly/example-task',
            'reward_points' => 10,
            'status' => 'active',
            'completion_mode' => 'click',
        ]);

        $this->actingAs($user)
            ->get(route('user.ads.view', $videoAd))
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/example-video', false)
            ->assertSee('Open task link in a new tab');

        $this->get(route('user.ads.view', $pageAd))
            ->assertOk()
            ->assertSee('Open this task on its website')
            ->assertSee('External websites and shortened links may block embedded viewing.')
            ->assertDontSee('src="https://bit.ly/example-task"', false)
            ->assertSee('href="https://bit.ly/example-task"', false)
            ->assertSee('Open task link in a new tab');
    }

    public function test_timed_ad_cannot_be_claimed_until_its_required_view_duration_passes(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 10]);
        $ad = Ad::create([
            'title' => 'Timed task',
            'link' => 'https://example.com/task',
            'reward_points' => 25,
            'status' => 'active',
            'completion_mode' => 'time',
            'view_duration_seconds' => 60,
        ]);
        $this->actingAs($user);

        $this->get(route('user.ads.view', $ad))->assertOk();
        $this->postJson(route('user.ads.complete', $ad))
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->travel(61)->seconds();
        $this->postJson(route('user.ads.complete', $ad))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('reward_points', 25);

        $this->assertSame(35, (int) $user->fresh()->points);
    }

    public function test_inactive_or_unlinked_ads_cannot_be_completed(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 10]);
        $ad = Ad::create([
            'title' => 'Inactive task',
            'link' => 'https://example.com/task',
            'reward_points' => 25,
            'status' => 'inactive',
        ]);

        $this->actingAs($user)
            ->postJson(route('user.ads.complete', $ad))
            ->assertNotFound();

        $this->assertSame(10, (int) $user->fresh()->points);
        $this->assertDatabaseCount('user_ad_completions', 0);
    }
}
