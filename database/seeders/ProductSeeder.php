<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        $products = [
            [
                'title' => 'MacBook Pro 13"',
                'description' => 'MacBook Pro en excellent état, utilisé 2 ans. Processeur M1, 8GB RAM, 256GB SSD.',
                'price' => 1200,
                'type' => 'vente',
                'category' => 'informatique',
                'condition' => 'bon état',
                'image' => 'https://via.placeholder.com/300x200?text=MacBook+Pro'
            ],
            [
                'title' => 'Vélo électrique',
                'description' => 'Vélo électrique pour adulte, autonomie 50km. Parfait pour les trajets quotidiens.',
                'price' => 800,
                'type' => 'achat',
                'category' => 'transport',
                'condition' => 'neuf',
                'image' => 'https://via.placeholder.com/300x200?text=Velo+Electrique'
            ],
            [
                'title' => 'Livres universitaires',
                'description' => 'Collection de livres de droit, état correct. Idéal pour étudiants.',
                'price' => 0,
                'type' => 'don',
                'category' => 'livres',
                'condition' => 'correct',
                'image' => 'https://via.placeholder.com/300x200?text=Livres'
            ],
            [
                'title' => 'iPhone 12',
                'description' => 'iPhone 12 128GB, écran intact, batterie en bon état.',
                'price' => 600,
                'type' => 'vente',
                'category' => 'téléphonie',
                'condition' => 'bon état',
                'image' => 'https://via.placeholder.com/300x200?text=iPhone+12'
            ],
            [
                'title' => 'Meuble TV',
                'description' => 'Meuble TV en bois massif, dimensions 120x40x50cm. Style moderne.',
                'price' => 200,
                'type' => 'achat',
                'category' => 'mobilier',
                'condition' => 'neuf',
                'image' => 'https://via.placeholder.com/300x200?text=Meuble+TV'
            ]
        ];

        foreach ($products as $productData) {
            $productData['user_id'] = $users->random()->id;
            Product::create($productData);
        }
    }
}