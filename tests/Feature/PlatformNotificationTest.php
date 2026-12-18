<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\PlatformNotification;
use App\Models\TokenDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_a_broadcast_and_users_can_view_it(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.notifications'))
            ->assertOk()
            ->assertSee('Create announcement')
            ->assertSee('Published notifications');

        $this->post(route('admin.notifications.store'), [
            'title' => 'Launch update',
            'message' => 'The official launch is coming soon.',
        ])->assertRedirect(route('admin.notifications'))
            ->assertSessionHas('success');

        $notification = PlatformNotification::firstOrFail();

        $this->actingAs($user)
            ->get(route('user.notifications'))
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Launch update')
            ->assertSee('The official launch is coming soon.')
            ->assertSee('Open notifications')
            ->assertSee(route('user.notifications'));
    }

    public function test_admin_can_delete_a_published_broadcast(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $notification = PlatformNotification::create([
            'title' => 'Old announcement',
            'message' => 'This message should be removed.',
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.notifications.destroy', $notification))
            ->assertRedirect(route('admin.notifications'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('platform_notifications', ['id' => $notification->id]);
    }

    public function test_notification_management_and_user_page_require_their_respective_authentication(): void
    {
        $this->get(route('admin.notifications'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('user.notifications'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_must_provide_a_title_and_message_to_publish(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.notifications.store'), [
                'title' => '',
                'message' => '',
            ])
            ->assertSessionHasErrors(['title', 'message']);

        $this->assertDatabaseCount('platform_notifications', 0);
    }

    public function test_running_a_lucky_draw_sends_a_private_notification_to_each_winner(): void
    {
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $winner = User::factory()->create(['name' => 'Lucky Winner']);
        $otherUser = User::factory()->create(['name' => 'Other User']);
        $draw = LuckyDraw::create([
            'title' => 'ZRK Lucky Draw November',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'active',
        ]);
        LuckyDrawEntry::create([
            'user_id' => $winner->id,
            'token_reward' => 10,
            'is_active' => true,
            'entered_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.lucky-draws'))
            ->post(route('admin.lucky-draw-run-now', $draw))
            ->assertRedirect(route('admin.lucky-draws'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('platform_notifications', [
            'user_id' => $winner->id,
            'title' => 'You won the monthly ZRK Lucky Draw!',
        ]);
        $winnerRecord = \App\Models\LuckyDrawWinner::where('lucky_draw_id', $draw->id)
            ->where('user_id', $winner->id)
            ->firstOrFail();
        $this->assertGreaterThan(0, (int) $winnerRecord->token_reward);
        $this->assertSame((int) $winnerRecord->token_reward, (int) $winner->fresh()->points);

        $this->actingAs($winner)
            ->get(route('user.notifications'))
            ->assertOk()
            ->assertSee('You won the monthly ZRK Lucky Draw!')
            ->assertSee('worth of ZRK');

        $this->actingAs($otherUser)
            ->get(route('user.notifications'))
            ->assertOk()
            ->assertDontSee('You won the monthly ZRK Lucky Draw!');
    }

    public function test_lucky_draw_winner_selection_requires_a_zrk_price_without_partial_writes(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create();
        $draw = LuckyDraw::create([
            'title' => 'ZRK Lucky Draw November',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'active',
        ]);
        LuckyDrawEntry::create([
            'user_id' => $user->id,
            'token_reward' => 10,
            'is_active' => true,
            'entered_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.lucky-draws'))
            ->post(route('admin.lucky-draw-run-now', $draw))
            ->assertRedirect(route('admin.lucky-draws'))
            ->assertSessionHas('error', 'ZRK price must be configured before the monthly draw can run.');

        $this->assertDatabaseCount('lucky_draw_winners', 0);
        $this->assertDatabaseHas('lucky_draw_entries', [
            'user_id' => $user->id,
            'is_active' => true,
        ]);
    }
}
