<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ride;
use App\Models\User;

class RideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        $rides = [
            [
                'departure' => 'Paris',
                'destination' => 'Versailles',
                'departure_lat' => 48.8566,
                'departure_lng' => 2.3522,
                'destination_lat' => 48.8014,
                'destination_lng' => 2.1301,
                'date' => '2024-01-20',
                'time' => '08:00',
                'available_seats' => 3,
                'price' => 8,
                'description' => 'Trajet quotidien pour le travail'
            ],
            [
                'departure' => 'Paris',
                'destination' => 'Orly',
                'departure_lat' => 48.8566,
                'departure_lng' => 2.3522,
                'destination_lat' => 48.7233,
                'destination_lng' => 2.3794,
                'date' => '2024-01-22',
                'time' => '14:30',
                'available_seats' => 2,
                'price' => 12,
                'description' => 'Direction aéroport'
            ],
            [
                'departure' => 'Versailles',
                'destination' => 'Saint-Germain-en-Laye',
                'departure_lat' => 48.8014,
                'departure_lng' => 2.1301,
                'destination_lat' => 48.8978,
                'destination_lng' => 2.0931,
                'date' => '2024-01-25',
                'time' => '10:15',
                'available_seats' => 1,
                'price' => 5,
                'description' => 'Trajet court entre villes'
            ],
            [
                'departure' => 'Paris',
                'destination' => 'Créteil',
                'departure_lat' => 48.8566,
                'departure_lng' => 2.3522,
                'destination_lat' => 48.7904,
                'destination_lng' => 2.4556,
                'date' => '2024-01-28',
                'time' => '16:45',
                'available_seats' => 2,
                'price' => 6,
                'description' => 'Retour de Paris'
            ],
            [
                'departure' => 'Paris',
                'destination' => 'Boulogne-Billancourt',
                'departure_lat' => 48.8566,
                'departure_lng' => 2.3522,
                'destination_lat' => 48.8355,
                'destination_lng' => 2.2413,
                'date' => '2024-01-30',
                'time' => '07:30',
                'available_seats' => 2,
                'price' => 7,
                'description' => 'Trajet matinal'
            ]
        ];

        foreach ($rides as $rideData) {
            $rideData['user_id'] = $users->random()->id;
            Ride::create($rideData);
        }
    }
}