<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CollaborationProject;
use App\Models\CryptoPayment;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\LuckyDrawWinner;
use App\Models\MiddleManApplication;
use App\Models\ProMembership;
use App\Models\StreakCheckin;
use App\Models\User;
use App\Models\UserBoost;
use App\Models\UserPromotion;
use App\Models\UserTokenTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_calculates_requested_token_purchase_and_revenue_totals(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['referral_earnings' => 3.25]);
        $referredUser = User::factory()->create([
            'referred_by' => $user->id,
            'referral_earnings' => 0.75,
        ]);
        $user->forceFill(['total_mined_tokens' => 1000])->save();
        $referredUser->forceFill(['total_mined_tokens' => 200])->save();

        $luckyDrawPayment = CryptoPayment::create([
            'user_id' => $user->id,
            'purpose' => 'lucky_draw',
            'usd_amount' => 10,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        LuckyDrawEntry::create([
            'user_id' => $user->id,
            'entry_payment_id' => $luckyDrawPayment->id,
            'token_reward' => 40,
        ]);
        UserTokenTransfer::create([
            'sender_id' => $user->id,
            'recipient_id' => $referredUser->id,
            'amount' => 25,
        ]);
        StreakCheckin::create([
            'user_id' => $user->id,
            'checkin_date' => now()->toDateString(),
            'day_of_week' => now()->dayOfWeekIso,
            'reward_points' => 7,
        ]);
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
            'name' => 'Lightning Tap',
            'purchased_price' => 20,
            'token_reward' => 80,
        ]);
        UserBoost::create([
            'user_id' => $user->id,
            'boost_type' => 'auto_mining',
            'boost_id' => 1,
            'name' => 'Starter Time Boost',
            'purchased_price' => 20,
            'token_reward' => 80,
        ]);
        UserPromotion::create([
            'user_id' => $user->id,
            'title' => 'Completed promotion',
            'price_paid' => 15,
            'status' => 'expired',
            'completed_at' => now(),
        ]);
        UserPromotion::create([
            'user_id' => $user->id,
            'title' => 'Incomplete promotion',
            'price_paid' => 20,
            'status' => 'active',
        ]);
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Approved paid collaboration',
            'description' => 'Completed review record.',
            'status' => 'approved',
            'submission_fee' => 5,
            'paid_at' => now(),
        ]);
        MiddleManApplication::create([
            'user_id' => $user->id,
            'full_name' => 'Approved exchanger',
            'phone' => '123456789',
            'experience' => 'Experienced exchanger.',
            'contact_method' => 'Email',
            'availability' => 'Available',
            'status' => 'approved',
            'fee_paid' => 5,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalMinedTokens', 1200)
            ->assertViewHas('totalReferralEarningTokens', 4.0)
            ->assertViewHas('totalExchangeTokens', 25)
            ->assertViewHas('totalLuckyDrawBoughtCount', 1)
            ->assertViewHas('totalLuckyDrawBoughtTokens', 40)
            ->assertViewHas('totalExchangeTokens', 25)
            ->assertViewHas('totalWeeklyStreakTokens', 7)
            ->assertViewHas('totalProMembershipTokens', 84)
            ->assertViewHas('totalSpeedBoosterTokens', 80)
            ->assertViewHas('totalTimeBoosterTokens', 80)
            ->assertViewHas('totalTokenSources', 1495.0)
            ->assertViewHas('totalProMemberships', 1)
            ->assertViewHas('totalProMembershipRevenue', 21.0)
            ->assertViewHas('totalSpeedBoosters', 1)
            ->assertViewHas('totalSpeedBoosterRevenue', 20.0)
            ->assertViewHas('totalTimeBoosters', 1)
            ->assertViewHas('totalTimeBoosterRevenue', 20.0)
            ->assertViewHas('totalCompletedPromotions', 1)
            ->assertViewHas('totalCompletedPromotionRevenue', 15.0)
            ->assertViewHas('totalCollaborationHistory', 1)
            ->assertViewHas('totalCollaborationRevenue', 5.0)
            ->assertViewHas('totalExchangers', 1)
            ->assertViewHas('totalExchangerRevenue', 5.0)
            ->assertViewHas('totalPremiumRevenue', 61.0)
            ->assertViewHas('totalFeeRevenue', 25.0)
            ->assertViewHas('totalEarningRevenue', 96.0)
            ->assertSee('Referrals Earnings')
            ->assertSee('Pro Membership Tokens')
            ->assertSee('Speed Booster Tokens')
            ->assertSee('Time Booster Tokens')
            ->assertSee('Total Overall Tokens')
            ->assertSee('dashboard-token-breakdown', false)
            ->assertSee('Total Premium Revenue')
            ->assertSee('Total Earning Revenue')
            ->assertDontSee('Total Clicks');
    }

    public function test_dashboard_displays_lucky_draw_winning_tokens(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create();
        $draw = LuckyDraw::create([
            'title' => 'Monthly Draw',
            'entry_fee' => 10,
            'draw_month' => '2026-12',
            'status' => 'completed',
        ]);
        LuckyDrawWinner::create([
            'lucky_draw_id' => $draw->id,
            'user_id' => $user->id,
            'box_title' => 'Gold Box',
            'token_reward' => 250,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalLuckyDrawWonTokens', 250)
            ->assertSee('Lucky Draw Winning Tokens')
            ->assertSee('250');
    }
}
