<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\City;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $marrakechId = City::where('name', 'Marrakech')->first()->id;
        $casaId = City::where('name', 'Casablanca')->first()->id;
        $fesId = City::where('name', 'Fès')->first()->id;

        $listings = [
            ['name' => 'Dr. El Mehdi', 'type' => 'docteur', 'specialty' => 'Gynécologue', 'address' => '6, Avenue Palestine, Marrakech', 'city_id' => $marrakechId],
            ['name' => 'Pharmacie Miftah Alatlas', 'type' => 'pharmacie', 'address' => 'Tanchacht, Marrakech', 'city_id' => $marrakechId],
            ['name' => 'Pharmacie El Hassani', 'type' => 'pharmacie', 'address' => 'Maarif, Casablanca', 'city_id' => $casaId],
            ['name' => 'Dr. Lahmar Youssef', 'type' => 'docteur', 'specialty' => 'Pédiatre', 'address' => 'Avenue Hassan II, Fès', 'city_id' => $fesId],
        ];

        foreach ($listings as $listing) {
            Listing::create($listing);
        }
    }
}