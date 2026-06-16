<?php

namespace Database\Seeders;

use App\Models\CustomElement;
use Illuminate\Database\Seeder;

class CustomElementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $elements = [
            // Flowers
            ['type' => 'flower', 'name' => 'Rose', 'price_modifier' => 3000, 'stock_quantity' => 100, 'description' => 'Mawar segar per tangkai', 'is_active' => true],
            ['type' => 'flower', 'name' => 'Lily', 'price_modifier' => 5000, 'stock_quantity' => 50, 'description' => 'Lily harum per tangkai', 'is_active' => true],
            ['type' => 'flower', 'name' => 'Sunflower', 'price_modifier' => 4000, 'stock_quantity' => 40, 'description' => 'Bunga matahari cerah', 'is_active' => true],
            
            // Paper
            ['type' => 'paper', 'name' => 'Transparan', 'price_modifier' => 3000, 'stock_quantity' => 99, 'description' => 'Kertas cellophane transparan', 'is_active' => true],
            ['type' => 'paper', 'name' => 'Kraft Paper', 'price_modifier' => 5000, 'stock_quantity' => 80, 'description' => 'Kertas kraft klasik', 'is_active' => true],
            
            // Colors
            ['type' => 'color', 'name' => 'Merah', 'price_modifier' => 2000, 'stock_quantity' => 100, 'description' => 'Warna merah cerah', 'is_active' => true],
            ['type' => 'color', 'name' => 'Putih', 'price_modifier' => 1500, 'stock_quantity' => 120, 'description' => 'Warna putih bersih', 'is_active' => true],

            // Sizes (Price modifier acts as multiplier/stem count)
            ['type' => 'size', 'name' => 'Small', 'price_modifier' => 8, 'description' => '8 tangkai bunga', 'is_active' => true],
            ['type' => 'size', 'name' => 'Medium', 'price_modifier' => 13, 'description' => '13 tangkai bunga', 'is_active' => true],
            ['type' => 'size', 'name' => 'Large', 'price_modifier' => 18, 'description' => '18 tangkai bunga', 'is_active' => true],

            // Themes
            ['type' => 'theme', 'name' => 'Birthday', 'is_active' => true],
            ['type' => 'theme', 'name' => 'Valentine', 'is_active' => true],
            ['type' => 'theme', 'name' => 'Graduation', 'is_active' => true],
        ];

        foreach ($elements as $element) {
            CustomElement::create($element);
        }
    }
}
