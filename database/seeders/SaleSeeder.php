<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Product;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        $salesData = [
            // Laptop Pro 15 - 15 sales
            ['product_id' => 1, 'quantity' => 2, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 1, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 3, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 1, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 2, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 1, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 4, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 2, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 1, 'price' => 15000000],
            ['product_id' => 1, 'quantity' => 3, 'price' => 15000000],
            
            // Smartphone X1 - 25 sales
            ['product_id' => 2, 'quantity' => 5, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 3, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 4, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 2, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 6, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 1, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 3, 'price' => 8500000],
            ['product_id' => 2, 'quantity' => 2, 'price' => 8500000],
            
            // Tablet Plus - 18 sales
            ['product_id' => 3, 'quantity' => 3, 'price' => 5200000],
            ['product_id' => 3, 'quantity' => 2, 'price' => 5200000],
            ['product_id' => 3, 'quantity' => 4, 'price' => 5200000],
            ['product_id' => 3, 'quantity' => 1, 'price' => 5200000],
            ['product_id' => 3, 'quantity' => 5, 'price' => 5200000],
            ['product_id' => 3, 'quantity' => 3, 'price' => 5200000],
            
            // Wireless Headphones - 35 sales
            ['product_id' => 4, 'quantity' => 10, 'price' => 2500000],
            ['product_id' => 4, 'quantity' => 8, 'price' => 2500000],
            ['product_id' => 4, 'quantity' => 5, 'price' => 2500000],
            ['product_id' => 4, 'quantity' => 7, 'price' => 2500000],
            ['product_id' => 4, 'quantity' => 5, 'price' => 2500000],
            
            // Smart Watch Pro - 28 sales
            ['product_id' => 5, 'quantity' => 6, 'price' => 3200000],
            ['product_id' => 5, 'quantity' => 4, 'price' => 3200000],
            ['product_id' => 5, 'quantity' => 7, 'price' => 3200000],
            ['product_id' => 5, 'quantity' => 5, 'price' => 3200000],
            ['product_id' => 5, 'quantity' => 6, 'price' => 3200000],
            
            // Camera 4K - 12 sales
            ['product_id' => 6, 'quantity' => 2, 'price' => 12000000],
            ['product_id' => 6, 'quantity' => 1, 'price' => 12000000],
            ['product_id' => 6, 'quantity' => 3, 'price' => 12000000],
            ['product_id' => 6, 'quantity' => 2, 'price' => 12000000],
            ['product_id' => 6, 'quantity' => 4, 'price' => 12000000],
        ];

        foreach ($salesData as $sale) {
            Sale::create([
                'product_id' => $sale['product_id'],
                'quantity' => $sale['quantity'],
                'price' => $sale['price'],
                'total_amount' => $sale['quantity'] * $sale['price'],
                'status' => 'completed',
            ]);
        }
    }
}

