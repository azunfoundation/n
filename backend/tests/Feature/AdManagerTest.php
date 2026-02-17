<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\AdZone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_ad_api_returns_ads_for_zone()
    {
        // Create a zone
        $zone = AdZone::create([
            'name' => 'home_header',
            'width' => 728,
            'height' => 90,
            'is_active' => true,
        ]);

        // Create an active ad
        Ad::create([
            'ad_zone_id' => $zone->id,
            'title' => 'Test Ad',
            'image_path' => 'ads/test.jpg',
            'target_url' => 'https://google.com',
            'is_active' => true,
        ]);

        // Call API
        $response = $this->get('/api/ads/home_header');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Test Ad']);
    }

    public function test_ad_api_returns_empty_for_inactive_zone()
    {
        AdZone::create([
            'name' => 'inactive_zone',
            'is_active' => false,
        ]);

        $response = $this->get('/api/ads/inactive_zone');

        $response->assertStatus(404);
    }
}
