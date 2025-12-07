<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VisitType;

class VisitTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Routine', 'Suivi', 'Urgence', 'Pharmacie', 'Clinique'];
        foreach ($types as $t) {
            VisitType::create(['label' => $t]);
        }
    }
}