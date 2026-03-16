<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(productSeeder::class);
        $products = [
            ['name' => 'Carottes', 'price' => 500, 'stock_quantity' => 50],
            ['name' => 'Tomates', 'price' => 300, 'stock_quantity' => 100],
            ['name' => 'Pommes de terre', 'price' => 400, 'stock_quantity' => 80],
            ['name' => 'Oignons', 'price' => 250, 'stock_quantity' => 60],
            ['name' => 'Ail', 'price' => 1000, 'stock_quantity' => 30],
            ['name' => 'Gingembre', 'price' => 800, 'stock_quantity' => 40],
            ['name' => 'Poivrons Verts', 'price' => 600, 'stock_quantity' => 70],
            ['name' => 'Piments Forts', 'price' => 200, 'stock_quantity' => 50],
            ['name' => 'Bananes Plantains', 'price' => 150, 'stock_quantity' => 90],
            ['name' => 'Manioc', 'price' => 100, 'stock_quantity' => 120],
            ['name' => 'Ignames', 'price' => 350, 'stock_quantity' => 70],
            ['name' => 'Patates Douces', 'price' => 300, 'stock_quantity' => 55],
            ['name' => 'Ananas', 'price' => 700, 'stock_quantity' => 40],
            ['name' => 'Mangues', 'price' => 500, 'stock_quantity' => 60],
            ['name' => 'Papayes', 'price' => 450, 'stock_quantity' => 35],
            ['name' => 'Avocats', 'price' => 600, 'stock_quantity' => 45],
            ['name' => 'Citrons', 'price' => 100, 'stock_quantity' => 100],
            ['name' => 'Oranges', 'price' => 150, 'stock_quantity' => 85],
            ['name' => 'Coco', 'price' => 1200, 'stock_quantity' => 30],
            ['name' => 'Arachides', 'price' => 500, 'stock_quantity' => 200],
            ['name' => 'Haricots Rouges', 'price' => 800, 'stock_quantity' => 150],
            ['name' => 'Riz', 'price' => 600, 'stock_quantity' => 300],
            ['name' => 'Maïs', 'price' => 400, 'stock_quantity' => 250],
            ['name' => 'Huile de Palme', 'price' => 1500, 'stock_quantity' => 100],
            ['name' => 'Huile Végétale', 'price' => 1800, 'stock_quantity' => 120],
            ['name' => 'Sel', 'price' => 100, 'stock_quantity' => 500],
            ['name' => 'Sucre', 'price' => 450, 'stock_quantity' => 400],
            ['name' => 'Poisson Fumé', 'price' => 2500, 'stock_quantity' => 20],
            ['name' => 'Viande de Bœuf', 'price' => 4000, 'stock_quantity' => 15],
            ['name' => 'Poulet Fermier', 'price' => 3500, 'stock_quantity' => 25],
            ['name' => 'Œufs', 'price' => 100, 'stock_quantity' => 300],
            ['name' => 'Pain', 'price' => 150, 'stock_quantity' => 200],
            ['name' => 'Farine', 'price' => 500, 'stock_quantity' => 150],
            ['name' => 'Lait', 'price' => 800, 'stock_quantity' => 100],
            ['name' => 'Café', 'price' => 2000, 'stock_quantity' => 40],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'price' => $product['price'],
                'stock_quantity' => $product['stock_quantity'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}