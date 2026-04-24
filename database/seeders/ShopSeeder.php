<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();
        
        $shopImages = [
            'https://i.pinimg.com/1200x/5b/b0/bd/5bb0bd5bddc48c2c35212092174e0bb3.jpg',
            'https://i.pinimg.com/736x/12/ed/fc/12edfcbee4f8a037678d2bef464fd8b5.jpg',
            'https://i.pinimg.com/1200x/52/6e/0f/526e0f5b1015464cb97325608eb41813.jpg'
        ];

        $shops = [
            [
                'name' => 'Gaz Plus Akpakpa',
                'city' => 'Cotonou',
                'neighborhood' => 'Akpakpa',
                'address' => 'Près du marché',
                'image_url' => $shopImages[0],
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Boutique Saint-Jean',
                'city' => 'Cotonou',
                'neighborhood' => 'Saint-Jean',
                'address' => 'Carrefour Saint-Jean',
                'image_url' => $shopImages[1],
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'ProxyGaz Fidjrossè',
                'city' => 'Cotonou',
                'neighborhood' => 'Fidjrossè',
                'address' => 'Route de la plage',
                'image_url' => $shopImages[2],
                'is_active' => true,
                'is_premium' => true,
            ],
            [
                'name' => 'Calavi Gaz 1',
                'city' => 'Abomey-Calavi',
                'neighborhood' => 'Zogbadjè',
                'address' => 'Derrière UAC',
                'image_url' => $shopImages[0],
                'is_active' => true,
                'is_premium' => false,
            ],
            [
                'name' => 'Togoudo Gaz',
                'city' => 'Abomey-Calavi',
                'neighborhood' => 'Togoudo',
                'address' => 'Place Togoudo',
                'image_url' => $shopImages[1],
                'is_active' => true,
                'is_premium' => true,
            ],
        ];

        foreach ($shops as $shopData) {
            \App\Models\Shop::create(array_merge($shopData, ['user_id' => $user->id]));
        }
    }
}
