<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'INOSIFOL', 'description' => 'Complément pour la fertilité féminine'],
            ['name' => 'FERTIBOOST', 'description' => 'Stimulant hormonal naturel'],
            ['name' => 'GLO-PRENATAL', 'description' => 'Complément de grossesse enrichi'],
            ['name' => 'GLO-D3', 'description' => 'Vitamine D3 pour les os et l’immunité'],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}