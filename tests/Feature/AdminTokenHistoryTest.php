<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Ad;
use App\Models\SpecialAd;
use App\Models\User;
use App\Models\UserAdCompletion;
use App\Models\UserPointAdjustment;
use App\Models\UserSpecialAdCompletion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTokenHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_totals_include_task_rewards_and_audited_adjustments_with_separate_histories(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['name' => 'History User']);
        $regularAd = Ad::create([
            'title' => 'Regular task reward',
            'link' => 'https://example.com/task',
            'reward_points' => 25,
            'status' => 'active',
        ]);
        $specialAd = SpecialAd::create([
            'title' => 'Special task reward',
            'reward_points' => 20,
            'sort_order' => 1,
            'status' => 'active',
        ]);
        UserAdCompletion::create([
            'user_id' => $user->id,
            'ad_id' => $regularAd->id,
            'reward_points' => 25,
            'completed_at' => now(),
        ]);
        UserSpecialAdCompletion::create([
            'user_id' => $user->id,
            'special_ad_id' => $specialAd->id,
            'reward_points' => 20,
            'completed_at' => now(),
        ]);
        UserPointAdjustment::create([
            'user_id' => $user->id,
            'admin_id' => $admin->id,
            'action' => 'add',
            'amount' => 100,
            'reason' => 'Adjustment credit',
        ]);
        UserPointAdjustment::create([
            'user_id' => $user->id,
            'admin_id' => $admin->id,
            'action' => 'subtract',
            'amount' => 20,
            'reason' => 'Adjustment debit',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalTaskTokens', 45)
            ->assertViewHas('totalAddedTokens', 100)
            ->assertViewHas('totalSubtractedTokens', 20)
            ->assertViewHas('totalTokenSources', 125.0)
            ->assertSee('125.00000')
            ->assertSee('Total Overall Tokens');

        $this->get(route('admin.task-token-history'))
            ->assertOk()
            ->assertSee('Task ZRK History')
            ->assertSee('Regular task reward')
            ->assertSee('Special task reward')
            ->assertSee('Ad task')
            ->assertSee('Special task');

        $this->get(route('admin.added-token-history'))
            ->assertOk()
            ->assertSee('Added ZRK History')
            ->assertSee('Adjustment credit')
            ->assertSee('+100');

        $this->get(route('admin.subtracted-token-history'))
            ->assertOk()
            ->assertSee('Subtracted ZRK History')
            ->assertSee('Adjustment debit')
            ->assertSee('−20');
    }
}
