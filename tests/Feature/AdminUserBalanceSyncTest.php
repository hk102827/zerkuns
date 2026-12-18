<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserBalanceSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_balance_adjustments_are_returned_by_the_live_user_balance_endpoint(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['points' => 100]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.users.points', $user), [
                'action' => 'add',
                'amount' => 25,
            ])
            ->assertRedirect(route('admin.users.manage', $user));

        $this->actingAs($user)
            ->getJson(route('user.balance'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private')
            ->assertJsonPath('points', 125)
            ->assertJsonPath('tokens', 125)
            ->assertJsonPath('live_points', 125)
            ->assertJsonPath('live_mining', 0)
            ->assertJsonPath('total_earning', 125);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.users.points', $user), [
                'action' => 'subtract',
                'amount' => 40,
            ])
            ->assertRedirect(route('admin.users.manage', $user));

        $this->actingAs($user)
            ->getJson(route('user.balance'))
            ->assertOk()
            ->assertJsonPath('points', 85)
            ->assertJsonPath('tokens', 85)
            ->assertJsonPath('live_points', 85)
            ->assertJsonPath('live_mining', 0)
            ->assertJsonPath('total_earning', 125);
    }

    public function test_token_balance_endpoint_requires_user_authentication(): void
    {
        $this->get(route('user.balance'))
            ->assertRedirect(route('login'));
    }
}
