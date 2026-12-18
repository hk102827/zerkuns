<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserBoost;
use App\Models\ProMembership;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaMinerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_earning_balance_keeps_zrk_unit_beside_live_number(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'points' => 3210,
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                '<span id="pointsText" data-user-token-balance>3,210.00000</span>',
                '<span class="dash-stat-unit">ZRK</span>',
            ], false);
    }

    public function test_total_earning_card_shows_current_balance_without_an_extra_premium_total(): void
    {
        $user = User::factory()->create(['is_active' => true, 'points' => 999]);
        ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 21,
            'token_reward' => 84,
            'starts_at' => now(),
            'expires_at' => now()->addYear(),
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Speed Booster',
            'token_reward' => 80,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Mining Booster',
            'token_reward' => 120,
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Total Earning')
            ->assertSee('Current Balance')
            ->assertSee('999')
            ->assertSee('Mining hours')
            ->assertDontSee('Premium purchases ZRK')
            ->assertDontSee('Pro membership ZRK')
            ->assertDontSee('Speed booster ZRK')
            ->assertDontSee('Mining booster ZRK');
    }

    public function test_dashboard_renders_dynamic_balance_mining_controls_and_existing_navigation_routes(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'points' => 3210,
            'total_mined_tokens' => 12345,
            'total_clicks' => 45,
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Zerkun')
            ->assertSee($user->name)
            ->assertDontSee('data-pwa-install-btn')
            ->assertSee('Total Earning')
            ->assertSee('Current Balance')
            ->assertSee('3,210.00000')
            ->assertSee('ZRK')
            ->assertSee('Mining rate')
            ->assertSee('Mining hours')
            ->assertSee('Total Mined')
            ->assertSee('dash-stats--summary')
            ->assertSee('dash-shortcuts--premium')
            ->assertSee('12,345.00000')
            ->assertDontSee('Registered accounts')
            ->assertDontSee('Points earned to date')
            ->assertDontSee('YOUR RANK')
            ->assertSee('Mine Now')
            ->assertSee('Mining Booster Bonus')
            ->assertSee('Mining Premium Bonus')
            ->assertSee('Lucky Draw')
            ->assertSee(route('user.pro-membership'))
            ->assertSee('Auto Miner Bonus')
            ->assertSee(route('user.boost.speed'))
            ->assertSee(route('user.boost.time'))
            ->assertSee('@media (max-width:720px)', false)
            ->assertSee('grid-template-columns:minmax(0,1fr)', false)
            ->assertSeeInOrder(['Total Earning', 'Current Balance', 'Mining rate', 'Mining hours', 'Weekly Streak', 'Monthly Streak', 'Auto Miner Bonus'])
            ->assertSee('Weekly Streak')
            ->assertSee('Monthly Streak')
            ->assertDontSee('Top miners')
            ->assertDontSee('View rankings')
            ->assertSee(route('user.miner.start'))
            ->assertSee(route('user.miner.status'))
            ->assertSee(route('user.dashboard'))
            ->assertDontSee('href="' . route('user.boost') . '"')
            ->assertSee(route('user.weekly-streak'))
            ->assertSee(route('user.monthly-streak'))
            ->assertSee('Lucky Draw')
            ->assertSee(route('user.lucky-draw'))
            ->assertSee('Tasks')
            ->assertSee(route('user.ads'))
            ->assertSee(route('user.refer'))
            ->assertSee(route('user.exchanger-profile'))
            ->assertSee(route('user.more'))
            ->assertSeeInOrder([
                '<a class="dash-profile-link"',
                '<span class="dash-profile-icon">',
                '<span class="dash-profile-name">' . $user->name . '</span>',
                '</a>',
            ], false)
            ->assertSee('<span>More</span>', false);
    }
}
