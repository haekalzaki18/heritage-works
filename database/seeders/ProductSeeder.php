<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Baggy Loose Washing Blue',
                'slug' => 'baggy-loose-washing-blue',
                'price' => 150000,
                'image' => 'products-images/01KWH711F1EJ88X90EH5AQYS1C.jpeg',
                'gallery' => [
                    'products-images/01KWH711F785Q5Q5HM824F7V76.jpeg',
                    'products-images/01KWH711FA55JPYYYY1RVEJVW8.jpeg',
                ],
                'description' => null,
            ],
            ['name' => 'Denim Ryoku', 'slug' => 'denim-ryoku', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Denim Olympus', 'slug' => 'denim-olympus', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Denim Naomi', 'slug' => 'denim-naomi', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Workpants Truker', 'slug' => 'workpants-truker', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Cargo Black', 'slug' => 'cargo-black', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Cargo Olive', 'slug' => 'cargo-olive', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Workjacket Type 2', 'slug' => 'workjacket-type-2', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
            ['name' => 'Pleated Denim Type 1', 'slug' => 'pleated-denim-type-1', 'price' => 150000, 'image' => null, 'gallery' => [], 'description' => null],
        ];

        foreach ($products as $data) {
            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Beri varian "All Size" dengan stok 10 untuk setiap produk (default testing)
            $product->variants()->updateOrCreate(
                ['size' => 'All Size'],
                ['stock' => 10]
            );
        }
    }
}