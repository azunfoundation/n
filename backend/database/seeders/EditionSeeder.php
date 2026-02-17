<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EditionSeeder extends Seeder
{
    public function run()
    {
        $regions = DB::table('regions')->get();
        // Generate for the last 7 days
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = Carbon::now()->subDays($i)->format('Y-m-d');
        }

        foreach ($regions as $region) {
            foreach ($dates as $date) {
                // Randomly skip some days/regions to make it realistic
                if (rand(0, 10) > 8) continue;

                $editionId = DB::table('editions')->insertGetId([
                    'region_id' => $region->id,
                    'publish_date' => $date,
                    'name' => "{$region->name} Edition",
                    'pdf_path' => 'demo/sample.pdf', // Placeholder
                    // 'status' => 'published', // Handled by default or might need to be explicit depending on schema version
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Generate 8-12 pages
                $pageCount = rand(8, 12);
                for ($p = 1; $p <= $pageCount; $p++) {
                    DB::table('pages')->insert([
                        'edition_id' => $editionId,
                        'page_number' => $p,
                        'image_path' => "https://via.placeholder.com/1000x1400.png?text={$region->name}+{$date}+Page+{$p}",
                        'thumbnail_path' => "https://via.placeholder.com/300x420.png?text={$region->name}+{$date}+Page+{$p}",
                        'width' => 1000,
                        'height' => 1400,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
