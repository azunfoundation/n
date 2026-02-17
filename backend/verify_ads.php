<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ad;
use App\Models\AdZone;
use Illuminate\Support\Facades\Http;

echo "--- Verifying Ad Manager ---\n";

// 1. Ensure Zone Exists
$zoneName = 'home_header';
$zone = AdZone::firstOrCreate(
    ['name' => $zoneName],
    [
        'width' => 728,
        'height' => 90,
        'description' => 'Main Header Ad',
        'is_active' => true
    ]
);
echo "1. Checked AdZone '{$zoneName}': ID {$zone->id}\n";

// 2. Ensure Active Ad Exists
$ad = Ad::firstOrCreate(
    ['title' => 'Test Verification Ad'],
    [
        'ad_zone_id' => $zone->id,
        'image_path' => 'ads/demo-banner.jpg', // Dummy path
        'target_url' => 'https://example.com',
        'is_active' => true,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]
);
echo "2. Checked Ad '{$ad->title}': ID {$ad->id}\n";

// 3. Test API
echo "3. Testing API Endpoint...\n";
$response = Http::get("http://localhost:8000/api/ads/{$zoneName}");

if ($response->successful()) {
    $ads = $response->json();
    echo "   API Response: " . count($ads) . " ads found.\n";
    
    $found = false;
    foreach ($ads as $a) {
        if ($a['id'] == $ad->id) {
            $found = true;
            echo "   SUCCESS: Created Ad found in API response.\n";
            break;
        }
    }
    
    if (!$found) {
        echo "   WARNING: Created Ad NOT found in API response (maybe cached or inactive?).\n";
    }
} else {
    echo "   FAILED: API returned status " . $response->status() . "\n";
}

echo "--- Verification Complete ---\n";
