<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
    }

    public function test_admin_can_update_user_account_fields_and_password(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'points' => 100,
        ]);
        $user->last_checkin_date = '2026-12-07';
        $user->save();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.manage', $user))
            ->assertOk()
            ->assertSee('Account details &amp; full account controls', false)
            ->assertSee($user->zrk_address)
            ->assertSee('Suspend account')
            ->assertDontSee('name="last_checkin_date"', false)
            ->assertDontSee('Balances and progress');

        $this->actingAs($admin, 'admin')
            ->put(route('admin.users.account.update', $user), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'referral_code' => 'NEWCODE1',
                'email_verified' => '1',
                'points' => 250,
                'total_mined_tokens' => 500,
                'total_clicks' => 3600,
                'referral_earnings' => '12.50',
                'mining_level' => 3,
                'monthly_streak_bonus' => 2,
                'mining_active_days' => 10,
                'current_streak' => 4,
                'best_streak' => 8,
                'last_checkin_date' => now()->toDateString(),
                'new_password' => 'newpassword123',
                'new_password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('admin.users.manage', $user));

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('NEWCODE1', $user->referral_code);
        $this->assertSame(100, (int) $user->points);
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_user_list_shows_available_balance(): void
    {
        $admin = $this->admin();
        User::factory()->create([
            'name' => 'Balance User',
            'points' => 275,
            'total_mined_tokens' => 900,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Available Balance')
            ->assertSee('275.00000 ZRK')
            ->assertDontSee('Mining ZRK');
    }

    public function test_account_updates_without_balance_and_progress_inputs_preserve_them(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create([
            'points' => 275,
            'total_mined_tokens' => 900,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.manage', $user))
            ->assertOk()
            ->assertDontSee('Balances and progress')
            ->assertDontSee('name="points"', false)
            ->assertSee('Quick ZRK adjustment')
            ->assertSee('Add ZRK');

        $this->put(route('admin.users.account.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'referral_code' => $user->referral_code,
            'email_verified' => '1',
        ])->assertRedirect(route('admin.users.manage', $user));

        $this->assertSame(275, (int) $user->fresh()->points);
        $this->assertSame(900, (int) $user->fresh()->total_mined_tokens);
    }

    public function test_suspending_user_blocks_login_and_authenticated_access_and_can_be_reversed(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.users.status.update', $user), [
                'is_active' => '0',
                'reason' => 'Policy review',
            ])
            ->assertRedirect(route('admin.users.manage', $user));

        $user->refresh();
        $this->assertFalse($user->is_active);
        $this->assertSame('Policy review', $user->suspension_reason);
        $this->assertNotNull($user->suspended_at);

        $this->post(route('login'), [
            'email' => 'member@example.com',
            'password' => 'secret123',
        ])->assertSessionHas('error', 'This account has been suspended. Contact support for assistance.');

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.users.status.update', $user), ['is_active' => '1'])
            ->assertRedirect(route('admin.users.manage', $user));

        $user->refresh();
        $this->assertTrue($user->is_active);
        $this->assertNull($user->suspended_at);
        $this->assertNull($user->suspension_reason);
    }

    public function test_admin_cannot_edit_or_suspend_an_admin_account_through_user_management(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.manage', $admin->id))
            ->assertNotFound();

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.users.status.update', $admin->id), ['is_active' => '0'])
            ->assertNotFound();
    }
}
