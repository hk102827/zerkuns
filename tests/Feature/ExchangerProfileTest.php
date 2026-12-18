<?php

namespace Tests\Feature;

use App\Models\MiddleManApplication;
use App\Models\MiddleManBid;
use App\Models\Ad;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawWinner;
use App\Models\ProMembership;
use App\Models\User;
use App\Models\UserAdCompletion;
use App\Models\UserBoost;
use App\Models\UserTokenTransfer;
use App\Models\UserWeeklyStreakClaim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExchangerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_is_not_listed_on_more_page_and_profile_page_remains_available(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('user.more'))
            ->assertOk()
            ->assertDontSee('Manage your exchanger profile and offers');

        $this->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertDontSee('Exchanger profile')
            ->assertDontSee('Create an Exchanger Profile');
    }

    public function test_profile_shows_account_details_and_effective_mining_rate(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'name' => 'Meta Miner',
            'email' => 'miner@example.com',
            'points' => 12345,
            'total_clicks' => 90000,
            'mining_level' => 4,
            'monthly_streak_bonus' => 3,
            'referral_code' => 'MINER123',
            'usdt_balance' => 25,
            'total_mined_tokens' => 350,
            'referral_earnings' => 12,
        ]);

        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Lightning Tap',
            'description' => '2X Mining Speed',
            'token_reward' => 10,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 2,
            'name' => 'Bronze Time Boost',
            'description' => '+2 points per second',
            'token_reward' => 20,
        ]);
        ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 41,
            'token_reward' => 5,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
        ]);
        $task = Ad::create([
            'title' => 'Profile source task',
            'link' => 'https://example.com/task',
            'reward_points' => 25,
            'status' => 'active',
        ]);
        UserAdCompletion::create([
            'user_id' => $user->id,
            'ad_id' => $task->id,
            'reward_points' => 25,
            'completed_at' => now(),
        ]);
        User::factory()->count(2)->create(['referred_by' => $user->id]);
        UserWeeklyStreakClaim::create([
            'user_id' => $user->id,
            'streak_day' => 7,
            'bonus_hours' => 2,
            'claimed_at' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertSee('Meta Miner')
            ->assertSee('miner@example.com')
            ->assertSee('12')
            ->assertSee('Mining time')
            ->assertDontSee('per tap')
            ->assertDontSee('Mining level')
            ->assertSee('Pro Essential')
            ->assertSee('Weekly streaks claimed')
            ->assertSee('Monthly streaks claimed')
            ->assertSee('Personal Deposit Address')
            ->assertSee($user->zrk_address)
            ->assertSee('Joining date')
            ->assertSee('Referral code')
            ->assertSee('Total team')
            ->assertSee('<div class="profile-detail-label">Current balance</div>', false)
            ->assertSee('<div class="profile-detail-label">Sent ZRK</div>', false)
            ->assertSee('<div class="profile-detail-label">Received ZRK</div>', false)
            ->assertSee('data-user-token-balance', false)
            ->assertSee('Total ZRK earning')
            ->assertSee('Mined ZRK')
            ->assertSee('Referral earned ZRK')
            ->assertSee('Pro membership ZRK')
            ->assertSee('Speed booster ZRK')
            ->assertSee('Mining booster ZRK')
            ->assertSee('Total ZRK earning')
            ->assertSee('Premium memberships')
            ->assertSee('Mining boost')
            ->assertSee('Time Expand')
            ->assertSee('5.00000 reward ZRK')
            ->assertSee('10.00000 reward ZRK')
            ->assertSee('20.00000 reward ZRK')
            ->assertDontSee('Bought ZRK')
            ->assertSee('Task earned ZRK')
            ->assertSee('Lucky draw bought ZRK')
            ->assertSee('Lucky draw win ZRK')
            ->assertSee('<span id="totalEarningText"', false)
            ->assertSee('12,345.00000')
            ->assertSee('Current balance')
            ->assertSee('Sent ZRK')
            ->assertSee('Received ZRK')
            ->assertSee('Premium details')
            ->assertSee('Claimed')
            ->assertDontSee('mining hours')
            ->assertSee('Streak details')
            ->assertSee('Exchange history')
            ->assertDontSee('No active mining cycle')
            ->assertDontSee('Direct referrals')
            ->assertDontSee('Referrals &amp; Referral Earnings');
    }

    public function test_profile_shows_sent_and_received_token_totals_without_transfer_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $recipient = User::factory()->create(['is_active' => true, 'name' => 'Recipient Alpha']);
        $sender = User::factory()->create(['is_active' => true, 'name' => 'Sender Beta']);

        UserTokenTransfer::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipient->id,
            'amount' => 125,
        ]);
        UserTokenTransfer::create([
            'sender_id' => $user->id,
            'recipient_id' => $sender->id,
            'amount' => 75,
        ]);
        UserTokenTransfer::create([
            'sender_id' => $sender->id,
            'recipient_id' => $user->id,
            'amount' => 900,
        ]);

        $this->actingAs($user)
            ->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertSee('Exchange history')
            ->assertSee('ZRK sent')
            ->assertSee('200')
            ->assertSee('ZRK received')
            ->assertSee('900')
            ->assertDontSee('Recipient Alpha')
            ->assertDontSee('Sender Beta');
    }

    public function test_profile_counts_confirmed_lucky_draw_wins_as_earned_zrk(): void
    {
        $user = User::factory()->create(['is_active' => true, 'total_mined_tokens' => 100]);
        $draw = LuckyDraw::create([
            'title' => 'Confirmed Prize Draw',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'completed',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Gold Box',
            'prize_amount' => 50,
            'token_reward' => 50,
            'status' => 'confirmed',
            'opened_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertSee('<span id="totalEarningText"', false)
            ->assertSee('0.00000')
            ->assertSee('Gold Box')
            ->assertSee('Won');
    }

    public function test_verified_exchanger_can_update_profile_and_add_exchange_offer_visible_on_middle_man_page(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        MiddleManApplication::create([
            'user_id' => $user->id,
            'full_name' => 'Old Name',
            'phone' => '123456789',
            'experience' => 'One year of experience.',
            'contact_method' => 'WhatsApp',
            'availability' => 'Full time',
            'status' => 'approved',
            'fee_paid' => 5,
            'submitted_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertDontSee('Exchanger profile')
            ->assertDontSee('Add Exchange Offer')
            ->assertDontSee('name="quantity"', false)
            ->assertDontSee('name="price"', false);

        $this->put(route('user.exchanger-profile.update'), [
            'full_name' => 'Updated Name',
            'phone' => '987654321',
            'experience' => 'Three years of experience.',
            'contact_method' => 'Telegram',
            'availability' => 'Part time',
        ])->assertRedirect(route('user.exchanger-profile'));

        $this->assertDatabaseHas('middle_man_applications', [
            'user_id' => $user->id,
            'full_name' => 'Updated Name',
            'phone' => '987654321',
            'contact_method' => 'Telegram',
        ]);

        $this->post(route('user.exchanger-profile.bids.store'), [
            'type' => 'buy',
            'quantity' => 250,
            'price' => '1.25000000',
        ])->assertRedirect(route('user.exchanger-profile'));

        $this->assertDatabaseHas('middle_man_bids', [
            'user_id' => $user->id,
            'type' => 'buy',
            'min_tokens' => 250,
            'max_tokens' => 250,
            'min_price' => '1.25000000',
            'max_price' => '1.25000000',
            'status' => 'active',
        ]);

        $this->get(route('user.traders'))
            ->assertOk()
            ->assertSee('P2P trading · Coming soon')
            ->assertSee('P2P trading is not available yet');
    }

    public function test_more_page_uses_exchangers_label_and_new_exchanger_routes(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.more'))
            ->assertOk()
            ->assertSee('>Traders</span>', false)
            ->assertSee(route('user.traders'))
            ->assertSee('>Exchange</span>', false)
            ->assertSee(route('user.exchange'));

        $this->get(route('user.traders'))
            ->assertOk()
            ->assertSee('P2P trading · Coming soon');

        $this->get('/user/more/middle-man?section=join')
            ->assertRedirect(route('user.traders', ['section' => 'join']));
    }

    public function test_trader_page_top_action_switches_between_verified_and_join_views(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]));

        $this->get(route('user.traders'))
            ->assertOk()
            ->assertSee('P2P trading · Coming soon')
            ->assertSee('Verified traders');

        $this->get(route('user.traders', ['section' => 'join']))
            ->assertOk()
            ->assertSee('P2P trading · Coming soon')
            ->assertDontSee('Become a Trader');
    }

    public function test_unverified_users_cannot_post_exchange_offers(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        MiddleManApplication::create([
            'user_id' => $user->id,
            'full_name' => 'Pending Name',
            'phone' => '123456789',
            'experience' => 'Experience.',
            'contact_method' => 'WhatsApp',
            'availability' => 'Full time',
            'status' => 'pending_admin_review',
            'fee_paid' => 5,
            'submitted_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('user.exchanger-profile.bids.store'), [
                'type' => 'sell',
                'quantity' => 100,
                'price' => '2.5',
            ])
            ->assertRedirect(route('user.exchanger-profile'));

        $this->assertDatabaseCount('middle_man_bids', 0);
    }

    public function test_exchanger_can_remove_only_their_own_active_offer(): void
    {
        $owner = User::factory()->create(['is_active' => true]);
        $otherUser = User::factory()->create(['is_active' => true]);
        MiddleManApplication::create([
            'user_id' => $owner->id,
            'full_name' => 'Verified Name',
            'phone' => '123456789',
            'experience' => 'Experience.',
            'contact_method' => 'WhatsApp',
            'availability' => 'Full time',
            'status' => 'approved',
            'fee_paid' => 5,
            'submitted_at' => now(),
        ]);
        $bid = MiddleManBid::create([
            'user_id' => $owner->id,
            'type' => 'sell',
            'min_tokens' => 100,
            'max_tokens' => 100,
            'min_price' => 2,
            'max_price' => 2,
            'status' => 'active',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('user.exchanger-profile.bids.destroy', $bid))
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('user.exchanger-profile.bids.destroy', $bid))
            ->assertRedirect(route('user.exchanger-profile'));

        $this->assertDatabaseHas('middle_man_bids', [
            'id' => $bid->id,
            'status' => 'inactive',
        ]);
    }
}
