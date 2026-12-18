<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CollaborationProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCollabRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_pending_collaboration_request_is_received_in_admin_queue(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['name' => 'Collab Requester']);
        $project = CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Request for Admin Review',
            'platform' => 'Example Platform',
            'description' => 'Collaboration request details.',
            'offer_details' => 'Offer details for review.',
            'contact_details' => 'requester@example.com',
            'status' => 'pending',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Unpaid draft should stay out',
            'description' => 'Payment has not been verified.',
            'status' => 'pending',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.collab-requests'))
            ->assertOk()
            ->assertSee('Paid requests awaiting decision')
            ->assertSee('Request for Admin Review')
            ->assertSee('Collab Requester')
            ->assertSee($user->zrk_address)
            ->assertSee('Offer details for review.')
            ->assertDontSee('Unpaid draft should stay out');

        $this->assertSame('pending', $project->fresh()->status);
    }

    public function test_details_page_shows_full_request_and_review_actions_move_it_to_history(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create(['name' => 'Detail Requester']);
        $approvedProject = CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Detailed Approved Project',
            'platform' => 'Review Platform',
            'link' => 'https://example.com/collab',
            'description' => 'Full project description for review.',
            'offer_details' => 'Full offer terms for review.',
            'contact_details' => 'reviewer@example.com',
            'status' => 'pending',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);
        $rejectedProject = CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Detailed Rejected Project',
            'description' => 'Second collaboration request.',
            'status' => 'pending',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
            'paid_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.collab-requests'))
            ->assertOk()
            ->assertSee(route('admin.collab-requests.show', $approvedProject));

        $this->get(route('admin.collab-requests.show', $approvedProject))
            ->assertOk()
            ->assertSee('Detailed Approved Project')
            ->assertSee('Full project description for review.')
            ->assertSee('Full offer terms for review.')
            ->assertSee('reviewer@example.com')
            ->assertSee($user->zrk_address)
            ->assertSee('Approve Request')
            ->assertSee('Reject Request');

        $this->patch(route('admin.collab-requests.update', $approvedProject), ['status' => 'approved'])
            ->assertRedirect(route('admin.collab-history'));
        $this->patch(route('admin.collab-requests.update', $rejectedProject), ['status' => 'rejected'])
            ->assertRedirect(route('admin.collab-history'));

        $this->assertDatabaseHas('collaboration_projects', ['id' => $approvedProject->id, 'status' => 'approved']);
        $this->assertDatabaseHas('collaboration_projects', ['id' => $rejectedProject->id, 'status' => 'rejected']);

        $this->get(route('admin.collab-history'))
            ->assertOk()
            ->assertSee('Detailed Approved Project')
            ->assertSee('Detailed Rejected Project');
    }

    public function test_admin_added_collaboration_history_shows_published_project_details(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        CollaborationProject::create([
            'user_id' => null,
            'title' => 'Admin Published Partnership',
            'platform' => 'Partner Platform',
            'link' => 'https://example.com/partner',
            'description' => 'Details for an admin-added collaboration.',
            'status' => 'approved',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.added-collab-history'))
            ->assertOk()
            ->assertSee('Added Collab Projects History')
            ->assertSee('Admin Published Partnership')
            ->assertSee('Partner Platform')
            ->assertSee('Details for an admin-added collaboration.')
            ->assertSee('https://example.com/partner');
    }
}
