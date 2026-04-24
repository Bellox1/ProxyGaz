<?php

namespace Database\Seeders;

use App\Models\GasModel;
use Illuminate\Database\Seeder;

class GasModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gasModels = [
            [
                'name' => 'Bouteille 6kg Oryx',
                'brand' => 'Oryx',
                'weight' => 6.00,
                'description' => 'Petite bouteille pratique pour la cuisine quotidienne.',
                'image_url' => 'https://i.pinimg.com/1200x/2d/bf/8e/2dbf8eddce52261de113cbb428107a49.jpg',
            ],
            [
                'name' => 'Bouteille 12.5kg Total',
                'brand' => 'TotalEnergies',
                'weight' => 12.50,
                'description' => 'Standard pour les familles béninoises.',
                'image_url' => 'https://i.pinimg.com/1200x/3f/b1/bb/3fb1bb9076d9969626c45e1687ff8d97.jpg',
            ],
            [
                'name' => 'Bouteille 6kg SODIGAZ',
                'brand' => 'SODIGAZ',
                'weight' => 6.00,
                'description' => 'Idéal pour les petits foyers.',
                'image_url' => 'https://i.pinimg.com/736x/17/63/b5/1763b598ebc67edf0b1d576f01332c35.jpg',
            ],
            [
                'name' => 'Bouteille 12.5kg Puma',
                'brand' => 'Puma Energy',
                'weight' => 12.50,
                'description' => 'Robuste et fiable.',
                'image_url' => 'https://i.pinimg.com/1200x/c9/4d/14/c94d14891b75ba902ce0cf20f0d250b4.jpg',
            ],
            [
                'name' => 'Bouteille 25kg Industrie',
                'brand' => 'Oryx',
                'weight' => 25.00,
                'description' => 'Pour les besoins importants.',
                'image_url' => 'https://i.pinimg.com/736x/c9/11/48/c91148add93711301467f0e116dd8f5c.jpg',
            ],
        ];

        foreach ($gasModels as $model) {
            GasModel::create($model);
        }
    }
}
