<?php

namespace Database\Seeders;

use App\Models\GasModel;
use App\Models\Shop;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();
        $gasModels = GasModel::all();

        // Prix de base par poids (réaliste pour le Bénin)
        $prixParPoids = [
            6    => 4500,
            12.5 => 8500,
            25   => 16000,
        ];

        // On laisse les 2 dernières boutiques sans stock
        $shopsWithStock = $shops->take($shops->count() - 2);

        foreach ($shopsWithStock as $index => $shop) {
            // Chaque boutique porte un sous-ensemble ALÉATOIRE de modèles
            // Entre 2 et 4 modèles parmi les 5 disponibles
            $nbModeles = rand(2, 4);
            $modelesBoutique = $gasModels->shuffle()->take($nbModeles);

            foreach ($modelesBoutique as $model) {
                $prixBase = $prixParPoids[$model->weight] ?? 5000;
                $variation = rand(-300, 500);
                $prix = $prixBase + $variation;

                // Quantités variées selon l'index de la boutique pour plus de réalisme
                $quantite = rand(3, 25);

                Stock::create([
                    'shop_id'      => $shop->id,
                    'gas_model_id' => $model->id,
                    'price'        => $prix,
                    'quantity'     => $quantite,
                ]);
            }
        }
    }
}
