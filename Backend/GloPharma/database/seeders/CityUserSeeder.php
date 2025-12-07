<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\City;

class CityUserSeeder extends Seeder
{
    public function run(): void
    {
        // Exemple d’assignation de 2 villes par délégué
        $salah = User::where('email', 'salah@glo-pharma.com')->first();
        $amina = User::where('email', 'amina@glo-pharma.com')->first();
        $youssef = User::where('email', 'youssef@glo-pharma.com')->first();

        $casablanca = City::where('name', 'Casablanca')->first();
        $settat = City::where('name', 'Settat')->first();
        $marrakech = City::where('name', 'Marrakech')->first();
        $fes = City::where('name', 'Fès')->first();
        $rabato = City::where('name', 'Rabat')->first();

        $salah->cities()->sync([$marrakech->id, $safi->id ?? $settat->id]);
        $amina->cities()->sync([$casablanca->id, $settat->id]);
        $youssef->cities()->sync([$fes->id, $rabato->id]);
    }
}