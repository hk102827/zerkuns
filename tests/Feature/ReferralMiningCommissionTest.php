<?php

namespace Tests\Feature;

use App\Models\ReferralHistory;
use App\Models\User;
use App\Services\ReferralCommissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReferralMiningCommissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_mining_points_pay_the_three_referral_levels_once(): void
    {
        $startedAt = Carbon::parse('2026-01-01 12:00:00');
        $this->travelTo($startedAt);

        $levelThree = User::factory()->create();
        $levelTwo = User::factory()->create(['referred_by' => $levelThree->id]);
        $levelOne = User::factory()->create(['referred_by' => $levelTwo->id]);
        $miner = User::factory()->create([
            'referred_by' => $levelOne->id,
            'monthly_streak_bonus' => 1,
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $startedAt->copy()->addHours(2),
        ]);

        $this->travel(100)->seconds();
        $this->actingAs($miner)
            ->getJson(route('user.miner.status'))
            ->assertOk()
            ->assertJsonPath('points', 100);

        $this->assertSame(10, (int) $levelOne->fresh()->points);
        $this->assertSame(5, (int) $levelTwo->fresh()->points);
        $this->assertSame(1, (int) $levelThree->fresh()->points);
        $this->assertSame(100, (int) $miner->fresh()->total_mined_tokens);
        $this->assertEquals(10, $levelOne->fresh()->referral_earnings);
        $this->assertEquals(5, $levelTwo->fresh()->referral_earnings);
        $this->assertEquals(1, $levelThree->fresh()->referral_earnings);
        $this->assertSame(3, ReferralHistory::count());
        $this->assertSame(
            [1, 2, 3],
            ReferralHistory::orderBy('level')->pluck('level')->all()
        );

        $this->getJson(route('user.miner.status'))->assertOk();
        $this->assertSame(10, (int) $levelOne->fresh()->points);
        $this->assertSame(3, ReferralHistory::count());
    }

    public function test_fractional_commissions_accumulate_until_they_make_whole_points(): void
    {
        $startedAt = Carbon::parse('2026-01-01 12:00:00');
        $this->travelTo($startedAt);

        $levelThree = User::factory()->create();
        $levelTwo = User::factory()->create(['referred_by' => $levelThree->id]);
        $levelOne = User::factory()->create(['referred_by' => $levelTwo->id]);
        $miner = User::factory()->create([
            'referred_by' => $levelOne->id,
            'monthly_streak_bonus' => 1,
            'mining_started_at' => $startedAt,
            'mining_last_credited_at' => $startedAt,
            'mining_ends_at' => $startedAt->copy()->addHours(2),
        ]);

        $this->travel(1)->second();
        $this->actingAs($miner)->getJson(route('user.miner.status'))->assertOk();

        $this->assertEquals(0.10, $levelOne->fresh()->referral_earnings);
        $this->assertEquals(0.05, $levelTwo->fresh()->referral_earnings);
        $this->assertEquals(0.01, $levelThree->fresh()->referral_earnings);
        $this->assertSame(0, (int) $levelOne->fresh()->points);

        $this->travel(9)->seconds();
        $this->getJson(route('user.miner.status'))->assertOk();
        $this->assertSame(1, (int) $levelOne->fresh()->points);
        $this->assertEquals(1, $levelOne->fresh()->referral_earnings);
    }

    public function test_non_mining_earnings_use_the_same_referral_commission_rates(): void
    {
        $levelThree = User::factory()->create();
        $levelTwo = User::factory()->create(['referred_by' => $levelThree->id]);
        $levelOne = User::factory()->create(['referred_by' => $levelTwo->id]);
        $earner = User::factory()->create(['referred_by' => $levelOne->id]);

        app(ReferralCommissionService::class)->awardForEarning($earner, 1000);

        $this->assertSame(100, (int) $levelOne->fresh()->points);
        $this->assertSame(50, (int) $levelTwo->fresh()->points);
        $this->assertSame(10, (int) $levelThree->fresh()->points);
        $this->assertEquals([100, 50, 10], ReferralHistory::orderBy('level')->pluck('commission')->all());
    }

    public function test_signup_does_not_award_a_fixed_referral_bonus(): void
    {
        $referrer = User::factory()->create([
            'referral_code' => 'INVITE42',
            'points' => 7,
            'referral_earnings' => 0,
        ]);

        $this->post('/register', [
            'name' => 'Referred Miner',
            'email' => 'referred-miner@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'ref' => 'INVITE42',
            'accept_legal' => '1',
        ])->assertRedirect(route('user.dashboard'));

        $this->assertSame(7, (int) $referrer->fresh()->points);
        $this->assertEquals(0, $referrer->fresh()->referral_earnings);
        $this->assertSame(0, ReferralHistory::count());
        $this->assertSame($referrer->id, User::where('email', 'referred-miner@example.com')->value('referred_by'));
    }

    public function test_referral_page_displays_three_levels_and_counts_the_network(): void
    {
        $levelThree = User::factory()->create();
        $levelTwo = User::factory()->create(['referred_by' => $levelThree->id]);
        $levelOne = User::factory()->create(['referred_by' => $levelTwo->id]);
        User::factory()->create(['referred_by' => $levelOne->id]);

        $this->actingAs($levelThree)
            ->get(route('user.refer'))
            ->assertOk()
            ->assertSee('10%')
            ->assertSee('5%')
            ->assertSee('1%')
            ->assertSee('Total Team')
            ->assertSee('Level 1 · 1 referrals')
            ->assertSee('Level 2 · 1 referrals')
            ->assertSee('Level 3 · 1 referrals')
            ->assertSee('data-rtab="history"', false)
            ->assertSee('px-4 py-2.5 text-xs font-bold text-cyan-200', false)
            ->assertDontSee('> Invite</button>', false)
            ->assertSee('Back to Referral Overview')
            ->assertSee('data-level-income-tab="1"', false)
            ->assertSee('data-level-income-tab="2"', false)
            ->assertSee('data-level-income-tab="3"', false)
            ->assertDontSee('+50 points');
    }

    public function test_referral_page_shows_income_sections_for_each_level_and_the_total(): void
    {
        $user = User::factory()->create();
        $levelOne = User::factory()->create(['referred_by' => $user->id]);
        $levelTwo = User::factory()->create(['referred_by' => $levelOne->id]);
        $levelThree = User::factory()->create(['referred_by' => $levelTwo->id]);

        foreach ([1 => [$levelOne, 12.5], 2 => [$levelTwo, 7.25], 3 => [$levelThree, 1.5]] as $level => [$referredUser, $commission]) {
            ReferralHistory::create([
                'user_id' => $user->id,
                'referred_user_id' => $referredUser->id,
                'level' => $level,
                'commission' => $commission,
            ]);
        }

        $this->actingAs($user)
            ->get(route('user.refer'))
            ->assertOk()
            ->assertSee('Income by referral level')
            ->assertSee('Level 1 · 10%')
            ->assertSee('Level 2 · 5%')
            ->assertSee('Level 3 · 1%')
            ->assertSee('id="level-income-1"', false)
            ->assertSee('id="level-income-2"', false)
            ->assertSee('id="level-income-3"', false)
            ->assertSee('12.50000 ZRK')
            ->assertSee('7.25000 ZRK')
            ->assertSee('1.50000 ZRK')
            ->assertSee('21.25000', false);
    }
}
