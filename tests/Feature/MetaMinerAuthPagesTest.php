<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaMinerAuthPagesTest extends TestCase
{
    use RefreshDatabase;
    public function test_login_page_uses_zerkun_auth_design_and_existing_login_fields(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Zerkun')
            ->assertSee(asset('logo.png'), false)
            ->assertSee(asset('favicon.ico'), false)
            ->assertSee('Welcome back')
            ->assertSee('action="' . url('/login') . '"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee(route('register'));
    }

    public function test_register_page_keeps_referral_code_and_existing_registration_fields(): void
    {
        $this->get(route('register', ['ref' => 'MINER123']))
            ->assertOk()
            ->assertSee('Zerkun')
            ->assertSee('Sign Up')
            ->assertSee('action="/register?ref=MINER123"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="accept_legal"', false)
            ->assertSee(route('terms'), false)
            ->assertSee(route('privacy'), false)
            ->assertSee('name="ref" type="text"', false)
            ->assertSee('value="MINER123"', false)
            ->assertSee('readonly', false)
            ->assertSee(route('login'));
    }

    public function test_register_page_shows_optional_editable_referral_field_without_link(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Referral code', false)
            ->assertSee('name="ref"', false)
            ->assertSee('optional', false)
            ->assertDontSee('readonly', false);
    }

    public function test_signup_creates_account_logs_user_in_and_redirects_to_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'New Miner',
            'email' => '  NEW.MINER@example.com  ',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'ref' => '',
            'accept_legal' => '1',
        ])
            ->assertRedirect(route('user.dashboard'));

        $user = User::where('email', 'new.miner@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue((bool) $user->is_active);
        $this->assertAuthenticatedAs($user);
    }

    public function test_signup_from_referral_link_creates_account_and_keeps_referrer(): void
    {
        $referrer = User::factory()->create(['referral_code' => 'INVITE42']);

        $this->post('/register?ref=INVITE42', [
            'name' => 'Linked Miner',
            'email' => 'linked-miner@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'ref' => 'INVITE42',
            'accept_legal' => '1',
        ])
            ->assertRedirect(route('user.dashboard'));

        $linkedUser = User::where('email', 'linked-miner@example.com')->first();

        $this->assertNotNull($linkedUser);
        $this->assertSame($referrer->id, $linkedUser->referred_by);
        $this->assertAuthenticatedAs($linkedUser);
    }

    public function test_privacy_and_terms_pages_render_and_link_to_each_other(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSeeText('Privacy Policy')
            ->assertSeeText('CNIC front and back images')
            ->assertSee(route('terms'), false);

        $this->get(route('terms'))
            ->assertOk()
            ->assertSeeText('Terms & Conditions')
            ->assertSeeText('Monthly ZRK Lucky Draw')
            ->assertSee(route('privacy'), false);
    }
}
