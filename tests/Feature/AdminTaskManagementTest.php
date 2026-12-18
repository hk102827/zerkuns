<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\Admin;
use App\Models\TaskHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_deactivate_reactivate_and_expire_tasks_with_history(): void
    {
        $admin = Admin::create([
            'name' => 'Task Admin',
            'email' => 'tasks@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.add-tasks.store'), [
                'title' => 'Seven day task',
                'link' => 'https://example.com/task',
                'reward_points' => 25,
                'description' => 'A task that expires after its selected duration.',
                'completion_mode' => 'click',
                'duration_days' => 7,
                'status' => 'active',
            ])
            ->assertRedirect();

        $ad = Ad::firstOrFail();
        $this->assertSame(7, (int) $ad->duration_days);
        $this->assertTrue($ad->expires_at->isFuture());
        $this->assertDatabaseHas('task_histories', ['ad_id' => $ad->id, 'event' => 'created', 'status' => 'active']);

        $this->patch(route('admin.add-tasks.status', $ad), ['status' => 'inactive'])->assertRedirect();
        $this->assertSame('inactive', $ad->fresh()->status);

        $this->patch(route('admin.add-tasks.status', $ad), ['status' => 'active'])->assertRedirect();
        $this->assertSame('active', $ad->fresh()->status);
        $this->assertTrue($ad->fresh()->expires_at->isFuture());

        $this->travel(8)->days();
        Ad::expirePastDue();
        $this->assertSame('inactive', $ad->fresh()->status);
        $this->assertSame(4, TaskHistory::where('ad_id', $ad->id)->count());

        $this->get(route('admin.task-history'))
            ->assertOk()
            ->assertSee('Seven day task')
            ->assertSee('A task that expires after its selected duration.')
            ->assertSee('Tasks History');
    }

    public function test_promotion_and_trader_pages_include_csrf_token_and_trader_join_omits_address_and_experience(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('user.more.promotion'))
            ->assertOk()
            ->assertSee('name="csrf-token"', false);

        $this->get(route('user.traders', ['section' => 'join']))
            ->assertOk()
            ->assertSee('name="csrf-token"', false)
            ->assertDontSee('name="address"', false)
            ->assertDontSee('name="experience"', false)
            ->assertDontSee('Complete residential address')
            ->assertDontSee('Describe your exchange experience');
    }
}
