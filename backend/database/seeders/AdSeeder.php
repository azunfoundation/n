<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdSeeder extends Seeder
{
    public function run()
    {
        $ads = [
            [
                'zone_name' => 'home_header',
                'zone_desc' => 'Top banner on Home Page',
                'width' => 728,
                'height' => 90,
                'title' => 'Premium Watch',
                'image_path' => 'https://via.placeholder.com/728x90.png?text=Premium+Watches+Sale',
                'target_url' => 'https://example.com/watches',
            ],
            [
                'zone_name' => 'home_footer',
                'zone_desc' => 'Bottom banner on Home Page',
                'width' => 728,
                'height' => 90,
                'title' => 'Real Estate',
                'image_path' => 'https://via.placeholder.com/728x90.png?text=Luxury+Apartments',
                'target_url' => 'https://example.com/real-estate',
            ],
            [
                'zone_name' => 'sidebar',
                'zone_desc' => 'Sidebar square ad',
                'width' => 300,
                'height' => 250,
                'title' => 'Tech Course',
                'image_path' => 'https://via.placeholder.com/300x250.png?text=Learn+Coding+Fast',
                'target_url' => 'https://example.com/course',
            ],
        ];

        foreach ($ads as $ad) {
            // 1. Create or Get Zone
            $zoneId = DB::table('ad_zones')->insertGetId([
                'name' => $ad['zone_name'],
                'description' => $ad['zone_desc'],
                'width' => $ad['width'],
                'height' => $ad['height'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Create Ad linked to Zone
            DB::table('ads')->insert([
                'ad_zone_id' => $zoneId,
                'title' => $ad['title'],
                'image_path' => $ad['image_path'],
                'target_url' => $ad['target_url'],
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
