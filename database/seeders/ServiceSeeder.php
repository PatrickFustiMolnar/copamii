<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\User;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        $services = [
            [
                'name' => 'Cours de piano',
                'description' => 'Cours de piano pour débutants et intermédiaires. Méthode adaptée à chaque élève.',
                'price' => 40,
                'type' => 'cours',
                'role' => 'prestataire',
                'location' => 'Paris 15ème'
            ],
            [
                'name' => 'Pitch startup',
                'description' => 'Besoin d\'aide pour préparer un pitch d\'investisseurs. Expérience en finance requise.',
                'price' => 150,
                'type' => 'pitch',
                'role' => 'client',
                'location' => 'Paris'
            ],
            [
                'name' => 'Cours de cuisine',
                'description' => 'Cours de cuisine française traditionnelle. Apprenez les techniques de base.',
                'price' => 60,
                'type' => 'cours',
                'role' => 'prestataire',
                'location' => 'Versailles'
            ],
            [
                'name' => 'Mentoring tech',
                'description' => 'Recherche mentor pour développement web. Technologies: Laravel, Vue.js, React.',
                'price' => 80,
                'type' => 'mentoring',
                'role' => 'client',
                'location' => 'Remote'
            ],
            [
                'name' => 'Traduction EN-FR',
                'description' => 'Service de traduction anglais-français. Spécialisé en documents techniques.',
                'price' => 25,
                'type' => 'traduction',
                'role' => 'prestataire',
                'location' => 'Remote'
            ]
        ];

        foreach ($services as $serviceData) {
            $serviceData['user_id'] = $users->random()->id;
            Service::create($serviceData);
        }
    }
}