<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RemovedVipBundleTest extends TestCase
{
    use RefreshDatabase;

    public function test_vip_bundle_button_and_routes_are_removed(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('user.more'))
            ->assertOk()
            ->assertDontSee('VIP Booster')
            ->assertDontSee('user.vip-booster');

        $this->get('/user/more/vip-booster')->assertNotFound();
        $this->post('/user/vip-booster/purchase', ['plan_id' => 1])->assertNotFound();
    }

    public function test_individual_speed_and_time_booster_pages_remain_available(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('user.boost.speed'))->assertOk()->assertSee('Speed Boosters');
        $this->get(route('user.boost.time'))->assertOk()->assertSee('Time Boosters');
    }
}
