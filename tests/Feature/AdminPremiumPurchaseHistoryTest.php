<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ProMembership;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPremiumPurchaseHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_premium_history_cards_show_purchase_counts_and_total_awarded_tokens(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['name' => 'Premium Buyer', 'email' => 'premium@example.com']);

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
            'name' => 'Speed Plan',
            'purchased_price' => 20,
            'token_reward' => 80,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Mining Plan',
            'purchased_price' => 20,
            'token_reward' => 120,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.speed-booster-history'))
            ->assertOk()
            ->assertSee('Speed Boosters Bought')
            ->assertSee('Speed Boosters Bought ZRK')
            ->assertSee('80')
            ->assertDontSee('Users Who Bought Speed Boosters');

        $this->get(route('admin.time-booster-history'))
            ->assertOk()
            ->assertSee('Total Time Boosters Bought')
            ->assertSee('Time Boosters Bought ZRK')
            ->assertSee('120')
            ->assertDontSee('Users Who Bought Time Boosters');

        $this->get(route('admin.pro-membership-history'))
            ->assertOk()
            ->assertSee('Total Pro Memberships Bought')
            ->assertSee('Pro Membership Bought ZRK')
            ->assertSee('84')
            ->assertDontSee('Users Who Bought Pro Memberships');
    }
}
