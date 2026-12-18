<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PlatformNotification;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_with_the_shared_zerkun_workspace(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create();

        $this->actingAs($admin, 'admin');

        $routes = [
            'admin.dashboard',
            'admin.speed-booster-history',
            'admin.time-booster-history',
            'admin.pro-membership-history',
            'admin.exchange-history',
            'admin.verified-exchangers',
            'admin.users',
            'admin.users.show',
            'admin.users.manage',
            'admin.notifications',
            'admin.level-up-history',
            'admin.lucky-draws',
            'admin.lucky-draw-winners',
            'admin.lucky-draw-participants-history',
            'admin.paid-promotion-requests',
            'admin.paid-promotion-history',
            'admin.add-tasks',
            'admin.special-ads',
            'admin.collab-requests',
            'admin.collab-history',
            'admin.add-collab',
            'admin.weekly-streak',
            'admin.task-token-history',
            'admin.added-token-history',
            'admin.subtracted-token-history',
        ];

        foreach ($routes as $routeName) {
            $parameters = str_starts_with($routeName, 'admin.users.') ? [$user] : [];

            $this->get(route($routeName, $parameters))
                ->assertOk()
                ->assertSee('Zerkun workspace')
                ->assertSee('Secure admin session')
                ->assertSee('ADMIN CONTROL CENTER')
                ->assertSee(route('admin.task-token-history'))
                ->assertSee(route('admin.added-token-history'))
                ->assertSee(route('admin.subtracted-token-history'));
        }
    }

    public function test_payment_gateway_admin_page_and_routes_are_removed(): void
    {
        $this->assertFalse(Route::has('admin.payment-gateways'));
        $this->assertFalse(Route::has('admin.payment-gateways.update'));
        $this->assertFalse(Route::has('admin.payment-gateways.toggle'));
        $this->assertFalse(Schema::hasTable('payment_gateways'));

        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Payment Gateways');

        $this->get('/admin/payment-gateways')->assertNotFound();
    }

    public function test_add_tasks_page_uses_new_url_and_label_and_old_ads_url_redirects(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/add-tasks')
            ->assertOk()
            ->assertSee('Add Tasks')
            ->assertSee('Add New Task')
            ->assertSee('Add Task')
            ->assertSee('/admin/add-tasks');

        $this->get('/admin/ads')
            ->assertRedirect('/admin/add-tasks');
    }

    public function test_add_tasks_accepts_a_shortened_task_url(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->from('/admin/add-tasks')
            ->post(route('admin.add-tasks.store'), [
                'title' => 'Visit task page',
                'link' => 'https://bit.ly/example-task',
                'reward_points' => 5,
                'description' => 'Open the shortened task link.',
                'completion_mode' => 'click',
                'status' => 'active',
                'duration_days' => 30,
            ])
            ->assertRedirect('/admin/add-tasks')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ads', [
            'title' => 'Visit task page',
            'link' => 'https://bit.ly/example-task',
        ]);
    }

    public function test_boosters_history_does_not_show_average_speed_summary_card(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.speed-booster-history'))
            ->assertOk()
            ->assertSee('Boosters Bought')
            ->assertSee('Total Speed Booster Revenue')
            ->assertSee('Users Who Bought Speed Boosters')
            ->assertDontSee('Avg Speed');
    }

    public function test_admin_dashboard_hides_recent_users_and_booster_buyers_history_sections(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Recent Users')
            ->assertDontSee('Booster Buyers History');
    }

    public function test_admin_dashboard_statistics_use_a_responsive_grid(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('dashboard-stats')
            ->assertSee('grid-template-columns:repeat(3,minmax(0,1fr))', false)
            ->assertSee('@media(max-width:760px)', false)
            ->assertSee('Total Mined ZRK')
            ->assertSee('Paid Promotions Revenue');
    }

    public function test_admin_header_notification_icon_shows_published_notification_count(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        PlatformNotification::create([
            'title' => 'First announcement',
            'message' => 'First message',
        ]);
        PlatformNotification::create([
            'title' => 'Second announcement',
            'message' => 'Second message',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin-notification-link', false)
            ->assertSee('aria-label="Notifications, 2 published"', false)
            ->assertSee('>2</span>', false);

        PlatformNotification::query()->delete();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Notifications, 0 published"', false)
            ->assertDontSee('class="admin-notification-count"', false);
    }

    public function test_speed_booster_history_shows_purchase_count_revenue_and_unique_users(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $firstUser = User::factory()->create(['name' => 'First Buyer']);
        $secondUser = User::factory()->create(['name' => 'Second Buyer']);

        UserBoost::create([
            'user_id' => $firstUser->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Lightning Tap',
            'description' => '2X Mining Speed',
            'purchased_price' => 20,
        ]);
        UserBoost::create([
            'user_id' => $firstUser->id,
            'boost_type' => 'booster',
            'boost_id' => 2,
            'name' => 'Power Strike',
            'description' => '4X Mining Speed',
            'purchased_price' => 35,
        ]);
        UserBoost::create([
            'user_id' => $secondUser->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Starter Time Boost',
            'description' => 'Auto mining',
            'purchased_price' => 20,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.speed-booster-history'))
            ->assertOk()
            ->assertSee('Speed Boosters Bought')
            ->assertSee('2')
            ->assertSee('$55.00000')
            ->assertSee('Users Who Bought Speed Boosters')
            ->assertSee('First Buyer')
            ->assertSee('Lightning Tap')
            ->assertDontSee('Starter Time Boost');
    }
}
