<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserTokenTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAddressTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_receive_unique_zrk_addresses(): void
    {
        $users = User::factory()->count(5)->create();
        $addresses = $users->pluck('zrk_address');

        $this->assertCount(5, $addresses->unique());
        foreach ($addresses as $address) {
            $this->assertMatchesRegularExpression('/^0x[a-f0-9]{40}$/', $address);
        }
    }

    public function test_transfer_pages_use_zrk_addresses_instead_of_user_ids(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get(route('user.token-exchange', ['mode' => 'receive']))
            ->assertOk()
            ->assertSee('Your ZRK Transfer Address')
            ->assertSee($user->zrk_address)
            ->assertSee('Copy Address')
            ->assertSee('not an on-chain wallet address')
            ->assertDontSee('User ID');

        $this->get(route('user.token-exchange', ['mode' => 'send']))
            ->assertOk()
            ->assertSee('Recipient ZRK Address')
            ->assertSee('name="recipient_address"', false)
            ->assertDontSee('name="recipient_id"', false)
            ->assertDontSee('User ID');
    }

    public function test_user_can_send_zrk_using_recipient_address_case_insensitively(): void
    {
        $sender = User::factory()->create(['is_active' => true, 'points' => 200]);
        $recipient = User::factory()->create(['is_active' => true, 'points' => 25]);

        $this->actingAs($sender)
            ->post(route('user.token-exchange.send'), [
                'recipient_address' => strtoupper($recipient->zrk_address),
                'amount' => 75,
            ])
            ->assertRedirect(route('user.token-exchange', ['mode' => 'send']));

        $this->assertSame(125, (int) $sender->fresh()->points);
        $this->assertSame(100, (int) $recipient->fresh()->points);
        $this->assertDatabaseHas('user_token_transfers', [
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'amount' => 75,
        ]);
    }

    public function test_user_id_is_not_accepted_as_a_transfer_address(): void
    {
        $sender = User::factory()->create(['is_active' => true, 'points' => 200]);
        $recipient = User::factory()->create(['is_active' => true, 'points' => 25]);

        $this->actingAs($sender)
            ->from(route('user.token-exchange', ['mode' => 'send']))
            ->post(route('user.token-exchange.send'), [
                'recipient_address' => (string) $recipient->id,
                'amount' => 75,
            ])
            ->assertRedirect(route('user.token-exchange', ['mode' => 'send']))
            ->assertSessionHasErrors('recipient_address');

        $this->assertSame(200, (int) $sender->fresh()->points);
        $this->assertSame(25, (int) $recipient->fresh()->points);
        $this->assertSame(0, UserTokenTransfer::count());
    }
}
