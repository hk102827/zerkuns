<?php

namespace Tests\Feature;

use App\Models\SpecialAd;
use App\Models\ReferralHistory;
use App\Models\User;
use App\Models\UserSpecialAdCompletion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpecialAdCompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_click_special_ad_is_embedded_and_can_only_be_claimed_once(): void
    {
        $referrer = User::factory()->create(['is_active' => true, 'points' => 0]);
        $user = User::factory()->create(['is_active' => true, 'points' => 7, 'referred_by' => $referrer->id]);
        $specialAd = SpecialAd::create([
            'title' => 'Partner task',
            'link' => 'https://example.com/special',
            'reward_points' => 15,
            'status' => 'active',
            'sort_order' => 1,
            'completion_mode' => 'click',
        ]);
        $this->actingAs($user);

        $this->get(route('user.ads.special.view', $specialAd))
            ->assertOk()
            ->assertSee('Open this task on its website')
            ->assertSee('Open task link in a new tab')
            ->assertSee('Claim 15.00000 ZRK');

        $this->postJson(route('user.ads.special.complete', $specialAd))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('reward_points', 15)
            ->assertJsonPath('points', 22);

        $this->assertSame(22, (int) $user->fresh()->points);
        $this->assertSame(1, (int) $referrer->fresh()->points);
        $this->assertEquals(1.5, (float) $referrer->fresh()->referral_earnings);
        $this->assertSame(1, ReferralHistory::where('user_id', $referrer->id)->count());

        $this->postJson(route('user.ads.special.complete', $specialAd))
            ->assertOk()
            ->assertJsonPath('already_completed', true)
            ->assertJsonPath('reward_points', 0)
            ->assertJsonPath('points', 22);

        $this->assertSame(1, UserSpecialAdCompletion::where('user_id', $user->id)->where('special_ad_id', $specialAd->id)->count());
        $this->assertEquals(1.5, (float) $referrer->fresh()->referral_earnings);
    }

    public function test_timed_special_ad_cannot_be_claimed_before_its_view_duration(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 7]);
        $specialAd = SpecialAd::create([
            'title' => 'Timed partner task',
            'link' => 'https://example.com/timed-special',
            'reward_points' => 15,
            'status' => 'active',
            'sort_order' => 1,
            'completion_mode' => 'time',
            'view_duration_seconds' => 60,
        ]);
        $this->actingAs($user);

        $this->get(route('user.ads.special.view', $specialAd))->assertOk();
        $this->postJson(route('user.ads.special.complete', $specialAd))
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->travel(61)->seconds();
        $this->postJson(route('user.ads.special.complete', $specialAd))
            ->assertOk()
            ->assertJsonPath('reward_points', 15)
            ->assertJsonPath('points', 22);
    }
}
