<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Main Editions (States)
        $states = [
            ['name' => 'Maharashtra', 'slug' => 'maharashtra'],
            ['name' => 'Telangana', 'slug' => 'telangana'],
            ['name' => 'New Delhi', 'slug' => 'new-delhi'],
        ];

        foreach ($states as $state) {
            $parentId = DB::table('regions')->insertGetId([
                'name' => $state['name'],
                'slug' => $state['slug'],
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Create Districts for each State
            $districts = [];
            if ($state['slug'] === 'maharashtra') {
                $districts = ['Mumbai', 'Pune', 'Nagpur', 'Nashik'];
            } elseif ($state['slug'] === 'telangana') {
                $districts = ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar'];
            } elseif ($state['slug'] === 'new-delhi') {
                $districts = ['Central Delhi', 'South Delhi', 'Noida', 'Gurugram'];
            }

            foreach ($districts as $district) {
                DB::table('regions')->insert([
                    'name' => $district,
                    'slug' => \Illuminate\Support\Str::slug($district),
                    'parent_id' => $parentId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
