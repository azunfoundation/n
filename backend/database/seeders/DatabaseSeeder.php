<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            SiteSettingsSeeder::class,
            RegionSeeder::class,
            AdSeeder::class,
            EditionSeeder::class,
        ]);
        
        // \App\Models\User::factory(1)->create([
        //     'name' => 'Admin User',
        //     'email' => 'admin@example.com',
        // ]);
    }
}
