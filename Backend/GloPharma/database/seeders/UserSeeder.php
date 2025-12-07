<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'code' => 'ADM001',
            'name' => 'Admin Principal',
            'email' => 'admin@glo-pharma.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Délégués
        $delegues = [
            [
                'code' => 'DEL001',
                'name' => 'Salah Oummouch',
                'email' => 'salah@glo-pharma.com',
                'password' => Hash::make('password'),
                'role' => 'delegue',
            ],
            [
                'code' => 'DEL002',
                'name' => 'Amina El Ghali',
                'email' => 'amina@glo-pharma.com',
                'password' => Hash::make('password'),
                'role' => 'delegue',
            ],
            [
                'code' => 'DEL003',
                'name' => 'Youssef Bennani',
                'email' => 'youssef@glo-pharma.com',
                'password' => Hash::make('password'),
                'role' => 'delegue',
            ]
        ];

        foreach ($delegues as $user) {
            User::create($user);
        }
    }
}
