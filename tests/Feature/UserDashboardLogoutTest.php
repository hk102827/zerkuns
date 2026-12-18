<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserPointAdjustment;
use App\Models\UserTokenTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_logout_button_next_to_profile_and_logout_ends_user_session(): void
    {
        $user = User::factory()->create(['is_active' => true, 'name' => 'Dashboard User']);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee(route('logout'))
            ->assertSee('Logout')
            ->assertSeeInOrder(['class="dash-profile-link"', 'class="dash-logout-form"'], false);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_total_earning_preserves_sent_and_subtracted_tokens_and_shows_current_mining_hours(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 100]);
        $recipient = User::factory()->create(['is_active' => true]);
        UserTokenTransfer::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipient->id,
            'amount' => 20,
        ]);
        UserPointAdjustment::create([
            'user_id' => $user->id,
            'admin_id' => null,
            'action' => 'subtract',
            'amount' => 10,
            'reason' => 'Test balance adjustment',
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Total Earning')
            ->assertSee('Current Balance')
            ->assertSee('130')
            ->assertSee('100')
            ->assertSee('Mining hours')
            ->assertSee('24 hours')
            ->assertSee('id="pointsText"', false)
            ->assertSee('id="minerActionLabel"', false);

        $this->getJson(route('user.balance'))
            ->assertOk()
            ->assertJsonPath('points', 100)
            ->assertJsonPath('total_earning', 130);
    }

    public function test_mobile_dashboard_keeps_native_touch_scrolling_and_zoom_enabled(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />', false)
            ->assertSee(asset('pwa.css') . '?v=13', false);

        $this->assertStringContainsString('touch-action: auto;', file_get_contents(public_path('pwa.css')));
    }
}
