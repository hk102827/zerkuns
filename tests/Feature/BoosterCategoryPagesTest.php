<?php

namespace Tests\Feature;

use App\Models\TokenDetail;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoosterCategoryPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_more_page_does_not_show_premium_mining_buttons(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/user/more')
            ->assertOk()
            ->assertDontSee('Premium Mining')
            ->assertDontSee('Speed Boosters')
            ->assertDontSee('Time Boosters')
            ->assertDontSee(route('user.boost.speed'))
            ->assertDontSee(route('user.boost.time'))
            ->assertDontSee('href="' . route('user.boost') . '"');
    }

    public function test_speed_boosters_page_only_shows_click_boosters(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.boost.speed'))
            ->assertOk()
            ->assertSee('Mining Bonus')
            ->assertSee(route('user.boost.speed.history'))
            ->assertSee('Essential')
            ->assertSee('Infinity')
            ->assertSee('4x mining rate for one month')
            ->assertSee('6x mining rate for one month')
            ->assertSee('1 month auto-mining')
            ->assertDontSee('ZRK/sec')
            ->assertDontSee('ZRK/hour')
            ->assertDontSee('Essential Speed')
            ->assertSee('class="card-stats"', false)
            ->assertSee('ZRK purchase')
            ->assertSee('Bonus')
            ->assertSee('Buy')
            ->assertDontSee('Popular')
            ->assertSee(route('user.crypto.deposit', [
                'amount' => 15,
                'purpose' => 'boost',
                'purpose_id' => 1,
            ]))
            ->assertSee(route('user.crypto.deposit', [
                'amount' => 150,
                'purpose' => 'boost',
                'purpose_id' => 12,
            ]))
            ->assertDontSee('Essential Auto-Mining')
            ->assertDontSee('Time Booster</button>', false);
    }

    public function test_speed_booster_purchase_redirects_to_the_secure_crypto_checkout(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $checkoutUrl = route('user.crypto.deposit', [
            'amount' => 15,
            'purpose' => 'boost',
            'purpose_id' => 1,
        ]);

        $this->actingAs($user)
            ->postJson(route('user.boost.purchase'), [
                'type' => 'booster',
                'id' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('redirect_url', $checkoutUrl);

        $this->get(route('user.boost.speed'))
            ->assertOk()
            ->assertSee('window.location.assign(d.redirect_url)');
    }

    public function test_speed_booster_history_shows_only_the_signed_in_users_purchased_plans(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Lightning Tap',
            'purchased_price' => 20,
            'token_reward' => 80,
        ]);
        UserBoost::create([
            'user_id' => $otherUser->id,
            'boost_type' => 'booster',
            'boost_id' => 2,
            'name' => 'Power Strike',
            'purchased_price' => 35,
            'token_reward' => 140,
        ]);

        $this->actingAs($user)
            ->get(route('user.boost.speed.history'))
            ->assertOk()
            ->assertSee('Speed Plan History')
            ->assertSee('Lightning Tap')
            ->assertSee('$20.00000')
            ->assertSee('80.00000 ZRK')
            ->assertDontSee('Power Strike')
            ->assertDontSee('$35.00000');
    }

    public function test_time_boosters_page_only_shows_time_boosters(): void
    {
        TokenDetail::create([
            'price' => '0.25000000',
            'official_launch_date' => now()->toDateString(),
        ]);
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.boost.time'))
            ->assertOk()
            ->assertSee('Auto Miners')
            ->assertSee(route('user.boost.time.history'))
            ->assertSee('Essential')
            ->assertSee('Infinity')
            ->assertDontSee('class="cdesc"', false)
            ->assertDontSee('Essential Auto-Mining')
            ->assertSee('ZRK purchase')
            ->assertDontSee('Buy 80 ZRK')
            ->assertSee('Bonus')
            ->assertSee('2x mining rate for 1 month')
            ->assertSee('2x mining rate for 2 months')
            ->assertSee('1 month auto-mining')
            ->assertDontSee('ZRK/sec')
            ->assertDontSee('ZRK/hour')
            ->assertSee('Buy Now')
            ->assertDontSee('Buy 80 ZRK')
            ->assertSee(route('user.crypto.deposit', [
                'amount' => 10,
                'purpose' => 'time_boost',
                'purpose_id' => 1,
            ]))
            ->assertDontSee('Essential Speed')
            ->assertDontSee('Click Boosters');
    }

    public function test_time_booster_history_shows_only_the_signed_in_users_purchased_plans(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Starter Time Boost',
            'purchased_price' => 20,
            'token_reward' => 80,
        ]);
        UserBoost::create([
            'user_id' => $otherUser->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 2,
            'name' => 'Bronze Time Boost',
            'purchased_price' => 35,
            'token_reward' => 140,
        ]);

        $this->actingAs($user)
            ->get(route('user.boost.time.history'))
            ->assertOk()
            ->assertSee('Time Plan History')
            ->assertSee('Starter Time Boost')
            ->assertSee('1 month')
            ->assertSee('$20.00000')
            ->assertSee('80.00000 ZRK')
            ->assertDontSee('Bronze Time Boost')
            ->assertDontSee('$35.00000');
    }

    public function test_time_booster_buy_buttons_are_available_without_a_token_price(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.boost.time'))
            ->assertOk()
            ->assertSee('Buy Now')
            ->assertSee(route('user.crypto.deposit', [
                'amount' => 100,
                'purpose' => 'time_boost',
                'purpose_id' => 12,
            ]));
    }
}
