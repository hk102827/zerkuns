<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\MiddleManApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TraderIdentityImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_join_form_has_four_required_identity_image_fields(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.traders', ['section' => 'join']))
            ->assertOk()
            ->assertSee('User photo')
            ->assertSee('CNIC front')
            ->assertSee('CNIC back')
            ->assertSee('Selfie holding your CNIC')
            ->assertSee('name="profile_image"', false)
            ->assertSee('name="cnic_front_image"', false)
            ->assertSee('name="cnic_back_image"', false)
            ->assertSee('name="selfie_with_cnic_image"', false);
    }

    public function test_identity_document_is_available_only_to_admin_and_served_from_private_storage(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $application = MiddleManApplication::create([
            'user_id' => $user->id,
            'full_name' => 'Applicant Name',
            'phone' => '123456789',
            'experience' => 'Exchange experience.',
            'contact_method' => 'WhatsApp',
            'availability' => 'Full time',
            'status' => 'pending_admin_review',
            'fee_paid' => 5,
            'cnic_front_image' => 'middle-man/identity/front.jpg',
        ]);
        Storage::disk('local')->put('middle-man/identity/front.jpg', 'private identity image test fixture');

        $documentUrl = route('admin.exchanger-requests.documents.show', [$application, 'cnic-front']);
        $this->actingAs($user)
            ->get($documentUrl)
            ->assertRedirect(route('admin.login'));

        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get($documentUrl)
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
