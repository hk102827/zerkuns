<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_and_successful_login_uses_existing_flow(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee(asset('logo.png'), false)
            ->assertSee(asset('favicon.ico'), false)
            ->assertSee('Administrator access')
            ->assertSee('Sign in to admin')
            ->assertSee(route('admin.login.post'));

        $this->post(route('admin.login.post'), [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
