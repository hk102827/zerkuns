<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\TokenDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_token_details_page_is_no_longer_available(): void
    {
        $this->get('/admin/token-details')->assertNotFound();
        $this->post('/admin/token-details')->assertNotFound();
    }

    public function test_admin_navigation_no_longer_links_to_token_details(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('ZRK Price &amp; Listing Date');
    }

    public function test_user_dashboard_hides_market_price_and_listing_cards(): void
    {
        TokenDetail::create([
            'price' => '0.0000000009',
            'official_launch_date' => today()->addMonth()->toDateString(),
        ]);

        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertDontSee('Current Price')
            ->assertDontSee('Listing Price')
            ->assertDontSee('Listing Date')
            ->assertDontSee('dash-market-summary', false);
    }

    public function test_token_reward_calculator_supports_ten_decimal_token_prices(): void
    {
        $reward = app(\App\Services\TokenRewardCalculator::class)
            ->calculate(1, '0.0000000009');

        $this->assertSame(1_111_111_111, $reward);
    }
}
