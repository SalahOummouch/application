<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CitySeeder::class,
            UserSeeder::class,
            VisitTypeSeeder::class,
            ProductSeeder::class,
            ListingSeeder::class,
            CityUserSeeder::class,
        ]);
    }
}