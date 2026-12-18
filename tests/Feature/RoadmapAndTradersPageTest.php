<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoadmapAndTradersPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_traders_page_is_a_p2p_coming_soon_landing_page(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.traders'))
            ->assertOk()
            ->assertSee('Peer-to-peer marketplace')
            ->assertSee('P2P trading · Coming soon')
            ->assertSee('Verified traders')
            ->assertSee('No offers or applications are being accepted from this page.');
    }

    public function test_social_page_shows_open_tokenomics_and_listing_roadmap(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => true]))
            ->get(route('user.more.social'))
            ->assertOk()
            ->assertSee('Roadmap & Tokenomics')
            ->assertSee('1,000,000,000 OPEN')
            ->assertSee('600,000,000 OPEN')
            ->assertSee('300,000,000 OPEN')
            ->assertSee('50,000,000 OPEN')
            ->assertSee('100% supply allocation')
            ->assertSee('0.00200 USDT')
            ->assertSee('Listing Price')
            ->assertSee('Listing Date')
            ->assertSee('Coming Soon')
            ->assertSee('Mine')
            ->assertSee('Grow')
            ->assertSee('Listing Potential')
            ->assertSee('higher than the current 0.00200 USDT')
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
    }
}
