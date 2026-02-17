<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing settings
        SiteSetting::truncate();

        SiteSetting::create([
            'site_name' => 'The Daily Harold',
            'brand_website' => 'www.dailyharold.com',
            'primary_color' => '#ef4444', // Red-500
            'secondary_color' => '#1f2937', // Gray-800
            'logo' => null, // Will use text fallback
            'enable_plans' => true,
            'enable_ads' => true,
            'enable_static_pages' => true,
        ]);
    }
}
