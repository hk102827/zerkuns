<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollaborationSubmissionFeeLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_fee_card_is_full_width_above_form_heading_and_no_whatsapp_handoff_is_shown(): void
    {
        $response = $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.collab.now'));

        $response->assertOk()
            ->assertSee('Submission fee: $5.00000 USDT')
            ->assertSee('Payment is required after submitting the form.');

        $html = $response->getContent();
        $heroPosition = strpos($html, 'Collaboration</div>');
        $feePosition = strpos($html, 'Submission fee: $5 USDT');
        $formHeadingPosition = strpos($html, 'Complete the form and pay the $5.00000 fee.');
        $formPosition = strpos($html, 'name="title"');

        $this->assertNotFalse($heroPosition);
        $this->assertNotFalse($feePosition);
        $this->assertNotFalse($formHeadingPosition);
        $this->assertNotFalse($formPosition);
        $this->assertLessThan($feePosition, $heroPosition);
        $this->assertLessThan($formHeadingPosition, $feePosition);
        $this->assertLessThan($formPosition, $feePosition);
        $this->assertStringContainsString('mb-4 flex w-full items-center gap-3', $html);
        $this->assertStringNotContainsString('wa.me/', $html);
        $this->assertStringNotContainsString('send the paid request to the team on WhatsApp', $html);
    }
}
