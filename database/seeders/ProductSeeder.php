<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Sunny Delight',
                'category' => 'ready_made',
                'price' => 250000,
                'description' => 'A bright arrangement of sunflowers and yellow roses.',
                'image_path' => 'images/bouquet-1.jpg',
                'theme' => 'birthday',
                'size' => 'medium',
            ],
            [
                'name' => 'Romantic Rose',
                'category' => 'ready_made',
                'price' => 350000,
                'description' => 'Classic red roses for your loved one.',
                'image_path' => 'images/bouquet-2.jpg',
                'theme' => 'romantic',
                'size' => 'large',
            ],
            [
                'name' => 'Purple Rain',
                'category' => 'ready_made',
                'price' => 200000,
                'description' => 'Elegant purple orchids and lilies.',
                'image_path' => 'images/bouquet-3.jpg',
                'theme' => 'friendship',
                'size' => 'small',
            ],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'slug' => Str::slug($product['name']),
            ]));
        }
    }
}
