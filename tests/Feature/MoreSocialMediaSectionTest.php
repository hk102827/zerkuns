<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoreSocialMediaSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_more_page_has_social_media_section_and_social_communities_button(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get('/user/more')
            ->assertOk()
            ->assertDontSee('Explore Zerkun')
            ->assertDontSee('Daily check-in rewards')
            ->assertSee('Zerkun officials')
            ->assertSee(route('user.more.social'));
    }

    public function test_social_communities_button_opens_social_page(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.more.social'))
            ->assertOk()
            ->assertSee('Roadmap & Tokenomics')
            ->assertSee('Official Social Media')
            ->assertSee('Facebook')
            ->assertSee('WhatsApp')
            ->assertSee('Instagram')
            ->assertSee('TikTok')
            ->assertSee('Telegram')
            ->assertSee('X / Twitter')
            ->assertSee(config('social.facebook'))
            ->assertSee(config('social.whatsapp'))
            ->assertSee(config('social.instagram'))
            ->assertSee(config('social.tiktok'))
            ->assertSee(config('social.telegram'))
            ->assertSee(config('social.x'));

        $response = $this->get(route('user.more.social'));
        $this->assertSame(6, substr_count($response->getContent(), 'class="tk-social-link"'));
    }

    public function test_user_leaderboard_page_and_more_button_are_removed(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get('/user/more')
            ->assertOk()
            ->assertDontSee('Top miners ranking')
            ->assertDontSee('/user/more/leaderboard');

        $this->get('/user/more/leaderboard')->assertNotFound();
    }
}
