<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories first
        $electronics = Category::firstOrCreate(['name' => 'Electronics', 'slug' => 'electronics']);
        $computers = Category::firstOrCreate(['name' => 'Computers', 'slug' => 'computers']);
        $accessories = Category::firstOrCreate(['name' => 'Accessories', 'slug' => 'accessories']);

        $products = [
            [
                'name' => 'Laptop Pro 15',
                'slug' => Str::slug('Laptop Pro 15'),
                'description' => 'High performance laptop dengan prosesor Intel Core i9 dan RAM 32GB',
                'price' => 15000000,
                'stock' => 45,
                'category_id' => $computers->id,
            ],
            [
                'name' => 'Smartphone X1',
                'slug' => Str::slug('Smartphone X1'),
                'description' => 'Smartphone flagship dengan kamera 108MP dan layar AMOLED',
                'price' => 8500000,
                'stock' => 120,
                'category_id' => $electronics->id,
            ],
            [
                'name' => 'Tablet Plus',
                'slug' => Str::slug('Tablet Plus'),
                'description' => 'Tablet 12 inch dengan stylus dan processor terbaru',
                'price' => 5200000,
                'stock' => 80,
                'category_id' => $electronics->id,
            ],
            [
                'name' => 'Wireless Headphones',
                'slug' => Str::slug('Wireless Headphones'),
                'description' => 'Headphone nirkabel dengan noise cancellation aktif',
                'price' => 2500000,
                'stock' => 200,
                'category_id' => $accessories->id,
            ],
            [
                'name' => 'Smart Watch Pro',
                'slug' => Str::slug('Smart Watch Pro'),
                'description' => 'Smartwatch dengan GPS, heart rate monitor, dan baterai 7 hari',
                'price' => 3200000,
                'stock' => 150,
                'category_id' => $accessories->id,
            ],
            [
                'name' => 'Camera 4K',
                'slug' => Str::slug('Camera 4K'),
                'description' => 'Kamera mirrorless 4K dengan sensor full frame dan AF cepat',
                'price' => 12000000,
                'stock' => 30,
                'category_id' => $electronics->id,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}


