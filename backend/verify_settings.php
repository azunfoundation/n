<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$setting = \App\Models\SiteSetting::first();
if ($setting) {
    echo "Site Name: " . $setting->site_name . "\n";
    echo "Brand Website: " . $setting->brand_website . "\n";
} else {
    echo "No settings found!\n";
}
