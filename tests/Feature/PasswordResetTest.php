<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_a_reset_link_and_reset_their_password(): void
    {
        Notification::fake();
        $user = User::factory()->create(['is_active' => true]);
        $newPassword = 'new-secure-password';
        $token = null;

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'));

        $this->actingAs($user)
            ->get(route('user.exchanger-profile'))
            ->assertOk()
            ->assertSee(route('password.request', ['email' => $user->email]));

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', 'If an account exists for that email address, we have sent a password reset link.');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))
            ->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('name="token"', false);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been reset. You can now sign in.');

        $this->assertTrue(Hash::check($newPassword, $user->fresh()->password));
    }

    public function test_forgot_password_response_does_not_reveal_if_an_email_exists(): void
    {
        Notification::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'not-registered@example.com'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'If an account exists for that email address, we have sent a password reset link.');

        Notification::assertNothingSent();
    }
}
