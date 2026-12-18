<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_rejected_without_legal_acceptance(): void
    {
        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'No Consent User',
                'email' => 'no-consent@example.com',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('accept_legal');

        $this->assertDatabaseMissing('users', ['email' => 'no-consent@example.com']);
    }

    public function test_registration_records_legal_acceptance_timestamp(): void
    {
        $this->post(route('register'), [
            'name' => 'Consented User',
            'email' => 'consented@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'accept_legal' => '1',
        ])->assertRedirect(route('user.dashboard'));

        $user = User::where('email', 'consented@example.com')->firstOrFail();
        $this->assertNotNull($user->legal_accepted_at);
        $this->assertAuthenticatedAs($user);
    }
}
