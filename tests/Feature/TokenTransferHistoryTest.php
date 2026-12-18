<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserTokenTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenTransferHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_exchangers_page_links_to_a_private_token_transfer_history_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('user.exchange'))
            ->assertOk()
            ->assertSee('History')
            ->assertSee(route('user.exchange.history'));

        $this->get(route('user.exchange.history'))
            ->assertOk()
            ->assertSee('ZRK sent')
            ->assertSee('ZRK received')
            ->assertSee('You have not sent any ZRK yet.')
            ->assertSee('You have not received any ZRK yet.');
    }

    public function test_transfer_history_shows_users_own_totals_and_records_only(): void
    {
        $user = User::factory()->create();
        $recipient = User::factory()->create(['name' => 'History Recipient']);
        $sender = User::factory()->create(['name' => 'History Sender']);
        $otherUser = User::factory()->create();
        $otherRecipient = User::factory()->create(['name' => 'Other Account Recipient']);

        UserTokenTransfer::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipient->id,
            'amount' => 125,
        ]);
        UserTokenTransfer::create([
            'sender_id' => $sender->id,
            'recipient_id' => $user->id,
            'amount' => 900,
        ]);
        UserTokenTransfer::create([
            'sender_id' => $otherUser->id,
            'recipient_id' => $otherRecipient->id,
            'amount' => 5000,
        ]);

        $this->actingAs($user)
            ->get(route('user.exchange.history'))
            ->assertOk()
            ->assertSee('125')
            ->assertSee('900')
            ->assertSee('To History Recipient')
            ->assertSee($recipient->zrk_address)
            ->assertSee('From History Sender')
            ->assertSee($sender->zrk_address)
            ->assertDontSee('Other Account Recipient')
            ->assertDontSee('5,000');
    }

    public function test_token_transfer_history_requires_authentication(): void
    {
        $this->get(route('user.exchange.history'))
            ->assertRedirect(route('login'));
    }
}
