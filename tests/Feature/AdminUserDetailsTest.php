<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\ProMembership;
use App\Models\ReferralHistory;
use App\Models\StreakCheckin;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_balance_cards_match_the_users_dashboard_live_balance(): void
    {
        $startedAt = \Illuminate\Support\Carbon::parse('2026-12-14 11:00:00');
        $this->travelTo($startedAt);
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin-balance@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create([
            'points' => 100,
            'total_mined_tokens' => 0,
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $startedAt->copy()->addHours(24),
        ]);

        $this->travel(10)->minutes();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('100.20833 ZRK');

        $this->get(route('admin.users.manage', $user))
            ->assertOk()
            ->assertSee('100.20833 ZRK');

        $this->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee('100.20833 ZRK');
    }

    public function test_admin_user_details_show_reward_totals_and_related_histories(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create([
            'points' => 999,
            'total_mined_tokens' => 1000,
            'referral_earnings' => 12.5,
            'referral_code' => 'DETAIL55',
            'current_streak' => 3,
            'best_streak' => 5,
            'monthly_streak_bonus' => 2,
            'mining_active_days' => 4,
        ]);
        $referral = User::factory()->create(['name' => 'Referred Member', 'referred_by' => $user->id]);
        ReferralHistory::create([
            'user_id' => $user->id,
            'referred_user_id' => $referral->id,
            'level' => 1,
            'commission' => 12.5,
        ]);
        StreakCheckin::create([
            'user_id' => $user->id,
            'checkin_date' => now()->toDateString(),
            'day_of_week' => 3,
            'reward_points' => 30,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'booster',
            'boost_id' => 1,
            'name' => 'Lightning Tap',
            'purchased_price' => 20,
            'token_reward' => 5,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Starter Time Boost',
            'purchased_price' => 20,
            'token_reward' => 10,
        ]);
        ProMembership::create([
            'user_id' => $user->id,
            'plan_id' => 1,
            'price_paid' => 21,
            'token_reward' => 7,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addYear(),
        ]);
        $draw = LuckyDraw::create([
            'title' => 'November Draw',
            'entry_fee' => 10,
            'draw_month' => now()->format('Y-m'),
            'status' => 'completed',
        ]);
        LuckyDrawParticipant::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'token_reward' => 20,
            'status' => 'selected',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Gold Box',
            'prize_amount' => 5,
            'token_reward' => 40,
            'status' => 'confirmed',
            'opened_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee($user->zrk_address)
            ->assertSee('class="profile-overview"', false)
            ->assertSee('<div class="profile-detail-label">Current balance</div>', false)
            ->assertSee('<div class="profile-detail-label">Sent ZRK</div>', false)
            ->assertSee('<div class="profile-detail-label">Received ZRK</div>', false)
            ->assertSee('1,000')
            ->assertSee('1,094.50000')
            ->assertSee('DETAIL55')
            ->assertSee('Account &amp; Mining Details', false)
            ->assertSee('Mining speed')
            ->assertSee('Total team')
            ->assertSee('Account Summary')
            ->assertSee('Premium Details')
            ->assertSee('Premiums')
            ->assertSee('Referred Member')
            ->assertSee($referral->zrk_address)
            ->assertSee('Lightning Tap')
            ->assertSee('Starter Time Boost')
            ->assertSee('November Draw')
            ->assertSee('Gold Box')
            ->assertSee('Effective mining speed')
            ->assertSee('Streak Details')
            ->assertSee('Weekly streak claims')
            ->assertSee('Monthly streak levels')
            ->assertSee('Lucky Draw')
            ->assertSee('Exchange History');
    }
}
