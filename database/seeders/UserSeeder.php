<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des utilisateurs de test
        $users = [
            [
                'name' => 'Jean Dupont',
                'email' => 'jean@example.com',
                'password' => Hash::make('password'),
                'phone' => '0123456789',
                'bio' => 'Passionné de vélo et de technologie'
            ],
            [
                'name' => 'Marie Martin',
                'email' => 'marie@example.com',
                'password' => Hash::make('password'),
                'phone' => '0987654321',
                'bio' => 'Professeure de piano et musicienne'
            ],
            [
                'name' => 'Pierre Moreau',
                'email' => 'pierre@example.com',
                'password' => Hash::make('password'),
                'phone' => '0555666777',
                'bio' => 'Développeur web freelance'
            ],
            [
                'name' => 'Sophie Bernard',
                'email' => 'sophie@example.com',
                'password' => Hash::make('password'),
                'phone' => '0444555666',
                'bio' => 'Chef cuisinier et formatrice'
            ],
            [
                'name' => 'Thomas Durand',
                'email' => 'thomas@example.com',
                'password' => Hash::make('password'),
                'phone' => '0333444555',
                'bio' => 'Étudiant en informatique'
            ]
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}