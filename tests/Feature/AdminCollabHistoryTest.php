<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CollaborationProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCollabHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_collaboration_history_cards_and_rows_include_only_reviewed_paid_requests(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
        ]);
        $user = User::factory()->create();

        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Approved paid request',
            'description' => 'Approved request details.',
            'status' => 'approved',
            'submission_fee' => 5,
            'paid_at' => now()->subDays(2),
        ]);
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Rejected paid request',
            'description' => 'Rejected request details.',
            'status' => 'rejected',
            'submission_fee' => 5,
            'paid_at' => now()->subDay(),
        ]);
        CollaborationProject::create([
            'user_id' => $user->id,
            'title' => 'Pending paid request',
            'description' => 'Still waiting for review.',
            'status' => 'pending',
            'submission_fee' => 5,
            'paid_at' => now(),
        ]);
        CollaborationProject::create([
            'title' => 'Admin-created collaboration',
            'description' => 'Published by the admin.',
            'status' => 'approved',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.collab-history'))
            ->assertOk()
            ->assertViewHas('totalProjects', 2)
            ->assertViewHas('totalRevenue', 10)
            ->assertViewHas('approvedProjects', 1)
            ->assertViewHas('rejectedProjects', 1)
            ->assertViewHas('history', function ($history) {
                return $history->total() === 2;
            })
            ->assertSee('Total Collabed Projects')
            ->assertSee('$10.00000')
            ->assertSee('Approved Projects')
            ->assertSee('Rejected Projects')
            ->assertSee('Approved paid request')
            ->assertSee('Rejected paid request')
            ->assertDontSee('Pending paid request')
            ->assertDontSee('Admin-created collaboration');
    }
}
