<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\UserPromotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPaidPromotionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_paid_promotions_requests(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $user = User::factory()->create([
            'name' => 'Promo User',
            'email' => 'promo@example.com',
        ]);

        UserPromotion::create([
            'user_id' => $user->id,
            'title' => 'My giveaway',
            'message' => 'Earn with me',
            'website_link' => 'https://example.com',
            'duration_days' => 7,
            'price_paid' => 20.00,
            'status' => 'pending_admin_review',
            'purchased_at' => now(),
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get(route('admin.paid-promotion-requests'));

        $response->assertOk();
        $response->assertSee('Paid Promotion Requests');
        $response->assertSee('Promo User');
        $response->assertSee('My giveaway');
        $response->assertSee('7 days');
        $response->assertSee('Complete');
        $response->assertSee('Total Requests');
        $response->assertSee('$20.00000');
        $response->assertSee(route('admin.paid-promotion-requests.show', UserPromotion::first()));

        $this->get(route('admin.paid-promotion-requests.show', UserPromotion::first()))
            ->assertOk()
            ->assertSee('Request Details')
            ->assertSee('Earn with me')
            ->assertSee('promo@example.com')
            ->assertSee('Payment records')
            ->assertSee('No payment records found.');

        $this->patch(route('admin.paid-promotion-requests.complete', UserPromotion::first()))
            ->assertRedirect(route('admin.paid-promotion-requests'))
            ->assertSessionHas('success', 'Promotion marked as complete.');

        $this->assertDatabaseHas('user_promotions', [
            'id' => UserPromotion::first()->id,
            'status' => 'expired',
        ]);
        $this->assertNotNull(UserPromotion::first()->fresh()->completed_at);

        $this->get(route('admin.paid-promotion-history'))
            ->assertOk()
            ->assertSee('Paid Promotion History')
            ->assertSee('Total Completed Tasks')
            ->assertSee('$20.00000')
            ->assertSee('My giveaway')
            ->assertSee($user->zrk_address);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Paid Promotions Revenue')
            ->assertSee('$20.00000');
    }
}
