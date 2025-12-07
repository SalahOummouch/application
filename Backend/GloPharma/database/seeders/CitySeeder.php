<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'Casablanca', 'region' => 'Casablanca-Settat'],
            ['name' => 'Marrakech', 'region' => 'Marrakech-Safi'],
            ['name' => 'Fès', 'region' => 'Fès-Meknès'],
            ['name' => 'Rabat', 'region' => 'Rabat-Salé-Kénitra'],
            ['name' => 'Tanger', 'region' => 'Tanger-Tétouan-Al Hoceima'],
            ['name' => 'Agadir', 'region' => 'Souss-Massa'],
            ['name' => 'Oujda', 'region' => 'Oriental'],
            ['name' => 'Settat', 'region' => 'Casablanca-Settat'],
            ['name' => 'Safì', 'region' => 'Marrakech-Safi'],
            ['name' => 'Meknès', 'region' => 'Fès-Meknès']
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}