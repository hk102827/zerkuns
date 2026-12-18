<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\UserTokenTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExchangeAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_exchange_history_displays_and_searches_by_zrk_addresses(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $sender = User::factory()->create(['name' => 'Address Sender']);
        $recipient = User::factory()->create(['name' => 'Address Recipient']);
        UserTokenTransfer::create([
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'amount' => 80,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.exchange-history'))
            ->assertOk()
            ->assertSee($sender->zrk_address)
            ->assertSee($recipient->zrk_address)
            ->assertDontSee('ID: ' . $sender->id)
            ->assertDontSee('ID: ' . $recipient->id);

        $this->get(route('admin.exchange-history', ['search' => $recipient->zrk_address]))
            ->assertOk()
            ->assertSee('Address Recipient')
            ->assertSee($recipient->zrk_address)
            ->assertDontSee('No ZRK exchanges found.');
    }
}
