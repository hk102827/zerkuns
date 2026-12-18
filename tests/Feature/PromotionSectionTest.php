<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CollaborationProject;
use App\Models\CryptoPayment;
use App\Models\UserPromotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PromotionSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_more_page_uses_the_project_feature_card_design_and_keeps_all_links(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/user/more')
            ->assertOk()
            ->assertDontSee('Explore Zerkun')
            ->assertSee('Promotion')
            ->assertSee('Mining system')
            ->assertSee('Community')
            ->assertSee('Collabed projects')
            ->assertSee('Collab Now')
            ->assertSee(route('user.more.promotion'))
            ->assertSee(route('user.collab.now'))
            ->assertSee(route('user.collab.projects'));

        $content = $response->getContent();
        $promotionSection = strpos($content, '>Promotion</h2>');
        $communitySection = strpos($content, '>Community</h2>');

        $this->assertNotFalse($promotionSection);
        $this->assertNotFalse($communitySection);
        $this->assertLessThan(strpos($content, 'Collab Now'), $promotionSection);
        $this->assertGreaterThan($communitySection, strpos($content, 'Collabed projects'));
    }

    public function test_collaboration_button_opens_collab_now_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.collab.now'))
            ->assertOk()
            ->assertSee('Collaboration')
            ->assertSee('Collab Now')
            ->assertDontSee('Collabed Projects')
            ->assertSee('name="title"', false)
            ->assertSee('Continue to $5.00000 Payment')
            ->assertSee('Submission fee: $5.00000 USDT')
            ->assertSee(route('user.collab.history'));
    }

    public function test_collaboration_history_shows_only_the_users_requests_and_review_status(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Awaiting admin decision',
            'description' => 'First own request.',
            'offer_details' => 'Offer awaiting decision.',
            'contact_details' => 'mine@example.com',
            'status' => 'pending',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Rejected collaboration',
            'description' => 'Second own request.',
            'offer_details' => 'Rejected offer.',
            'contact_details' => 'mine@example.com',
            'status' => 'rejected',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);
        CollaborationProject::create([
            'user_id' => $otherUser->id,
            'title' => 'Another users request',
            'description' => 'This request is private.',
            'offer_details' => 'Other user offer.',
            'contact_details' => 'other@example.com',
            'status' => 'approved',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.collab.history'))
            ->assertOk()
            ->assertSee('Collaboration Request History')
            ->assertSee('Awaiting admin decision')
            ->assertSee('Pending review')
            ->assertSee('Rejected collaboration')
            ->assertSee('Rejected')
            ->assertDontSee('Another users request')
            ->assertDontSee('other@example.com');
    }

    public function test_collabed_projects_have_a_separate_page_with_only_approved_projects(): void
    {
        $user = User::factory()->create();
        CollaborationProject::create([
            'title' => 'Approved community project',
            'description' => 'A visible approved project.',
            'status' => 'approved',
        ]);
        CollaborationProject::create([
            'title' => 'Pending community project',
            'description' => 'A project awaiting review.',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get(route('user.collab.projects'))
            ->assertOk()
            ->assertSee('Collabed Projects')
            ->assertSee('Approved community project')
            ->assertDontSee('Pending community project');
    }

    public function test_collaboration_submission_requires_fixed_fee_before_review(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)
            ->post(route('user.collab.submit'), [
                'title' => 'Community project',
                'platform' => 'Telegram',
                'link' => 'https://example.com/project',
                'description' => 'A collaboration project description.',
                'offer_details' => 'A clear collaboration offer.',
                'contact_details' => 'user@example.com',
            ]);

        $project = CollaborationProject::firstOrFail();
        $response->assertRedirect(route('user.crypto.deposit', [
            'amount' => '5.00000',
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
        ]));
        $this->assertSame('awaiting_payment', $project->status);
        $this->assertSame('5.00', $project->submission_fee);
        $this->assertNull($project->paid_at);
        $this->assertDatabaseCount('crypto_payments', 0);

        $this->actingAs($user)
            ->get(route('user.crypto.deposit', [
                'amount' => 5,
                'purpose' => 'collaboration_request',
                'purpose_id' => $project->id,
            ]))
            ->assertOk()
            ->assertSee('Pay Collaboration Fee')
            ->assertSeeInOrder(['id="usdAmount"', 'value="5"', 'readonly'], false);
    }

    public function test_collaboration_fee_must_be_exactly_five_dollars_and_payment_submission_activates_request(): void
    {
        Cache::flush();
        config([
            'services.paygate.base_url' => 'https://api.paygate.to',
            'services.paygate.wallets.USDT' => 'TPayoutWalletUsdtTrc20',
        ]);
        Http::fake(function ($request) {
            $path = (string) parse_url($request->url(), PHP_URL_PATH);

            if (str_ends_with($path, '/convert.php')) {
                return Http::response(['value_coin' => '5'], 200);
            }
            if ($path === '/crypto/info.php') {
                return Http::response([
                    'trc20' => ['usdt' => ['minimum_transaction_coin' => 1]],
                ], 200);
            }
            if (str_ends_with($path, '/wallet.php')) {
                return Http::response([
                    'address_in' => 'T-paygate-test-address',
                    'ipn_token' => 'paygate-test-token',
                ], 200);
            }
            if ($path === '/crypto/payment-status.php') {
                return Http::response([
                    'status' => 'paid',
                    'value_coin' => '5',
                    'coin' => 'trc20_usdt',
                ], 200);
            }

            return Http::response([], 404);
        });

        $user = User::factory()->create();
        $this->actingAs($user)->post(route('user.collab.submit'), [
            'title' => 'Paid collaboration',
            'platform' => 'Telegram',
            'description' => 'A collaboration project description.',
            'offer_details' => 'A clear collaboration offer.',
            'contact_details' => 'user@example.com',
        ]);
        $project = CollaborationProject::firstOrFail();

        $this->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => 4.99,
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
        ])->assertStatus(400);

        $paymentResponse = $this->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => 5,
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
        ])->assertOk()
            ->assertJsonPath('payment.usd_amount', '$5.00000');
        $paymentId = $paymentResponse->json('payment.id');

        $this->postJson(route('user.crypto.pay'), [
            'coin' => 'USDT',
            'usd_amount' => 5,
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
        ])->assertOk()
            ->assertJsonPath('payment.id', $paymentId);

        $this->postJson(route('user.crypto.confirm'), [
            'payment_id' => $paymentId,
            'tx_hash' => 'test-transaction-hash',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('redirect_url', route('user.collab.now'));

        $this->assertDatabaseHas('collaboration_projects', [
            'id' => $project->id,
            'status' => 'pending',
            'submission_fee' => 5,
        ]);
        $this->assertNotNull($project->fresh()->paid_at);
        $this->assertDatabaseHas('crypto_payments', [
            'id' => $paymentId,
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
            'status' => 'paid',
            'usd_amount' => 5,
        ]);
        $this->get(route('user.collab.now'))
            ->assertOk()
            ->assertSee('Payment successful. Your collaboration request has been submitted for review.');

        $this->postJson(route('user.crypto.confirm'), [
            'payment_id' => $paymentId,
            'tx_hash' => 'another-transaction-hash',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Payment already completed.');
    }

    public function test_collaboration_payment_cannot_be_used_for_another_users_request(): void
    {
        $owner = User::factory()->create();
        $project = CollaborationProject::create([
            'user_id' => $owner->id,
            'title' => 'Private collaboration',
            'description' => 'A collaboration project description.',
            'offer_details' => 'A clear collaboration offer.',
            'contact_details' => 'owner@example.com',
            'status' => 'awaiting_payment',
            'submission_fee' => 5,
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('user.crypto.pay'), [
                'coin' => 'USDT',
                'usd_amount' => 5,
                'purpose' => 'collaboration_request',
                'purpose_id' => $project->id,
            ])
            ->assertNotFound();
    }

    public function test_promotion_duration_plans_charge_the_matching_fee_and_save_selected_duration(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('user.more.promotion'))
            ->assertOk()
            ->assertSee('1 Day')
            ->assertSee('$10')
            ->assertSee('7 Days')
            ->assertSee('$15')
            ->assertSee('30 Days')
            ->assertSee('$20')
            ->assertSee('Choose promotion duration')
            ->assertSee('1 day')
            ->assertSee('data-days="1"', false)
            ->assertSee('data-days="7"', false)
            ->assertSee('data-days="30"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee(route('user.more.promotion.history'));

        foreach ([1 => 10, 7 => 15, 30 => 20] as $days => $price) {
            $response = $this->postJson(route('user.promotion.create-payment'), [
                'title' => 'Promotion for ' . $days . ' days',
                'website_link' => 'https://example.com/' . $days,
                'message' => 'A promotion description.',
                'duration_days' => $days,
                'coin' => 'USDT',
            ])->assertOk()
                ->assertJsonPath('duration_days', $days)
                ->assertJsonPath('payment.usd_amount', '$' . number_format($price, 5));

            $promoId = $response->json('promo_id');
            $this->assertDatabaseHas('user_promotions', [
                'id' => $promoId,
                'user_id' => $user->id,
                'duration_days' => $days,
                'price_paid' => $price,
                'status' => 'pending_payment',
            ]);
            $this->assertDatabaseHas('crypto_payments', [
                'purpose' => 'promotion',
                'purpose_id' => $promoId,
                'usd_amount' => $price,
            ]);
        }
    }

    public function test_promotion_creation_rejects_unavailable_durations(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('user.promotion.create-payment'), [
                'title' => 'Invalid duration',
                'website_link' => 'https://example.com',
                'message' => 'A promotion description.',
                'duration_days' => 3,
                'coin' => 'USDT',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('duration_days');

        $this->assertSame(0, UserPromotion::count());
        $this->assertSame(0, CryptoPayment::count());
    }

    public function test_promotion_history_shows_only_the_authenticated_users_records(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        UserPromotion::create([
            'user_id' => $user->id,
            'title' => 'My promotion',
            'website_link' => 'https://example.com/mine',
            'message' => 'My promotion details.',
            'duration_days' => 7,
            'price_paid' => 15,
            'status' => 'active',
            'purchased_at' => now(),
            'active_from' => now(),
            'expires_at' => now()->addDays(7),
        ]);
        UserPromotion::create([
            'user_id' => $otherUser->id,
            'title' => 'Other users promotion',
            'website_link' => 'https://example.com/other',
            'message' => 'Private promotion details.',
            'duration_days' => 1,
            'price_paid' => 10,
            'status' => 'active',
            'purchased_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.more.promotion.history'))
            ->assertOk()
            ->assertSee('My promotion')
            ->assertSee('My promotion details.')
            ->assertSee('15.00000')
            ->assertDontSee('Other users promotion')
            ->assertDontSee('Private promotion details.');
    }
}
