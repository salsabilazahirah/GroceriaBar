<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@groceria.com',
            'password' => Hash::make('123'),
            'role' => 'admin'
        ]);

        // Create Sample Products - Juice
        $products = [
            [
                'name' => 'Carrot Juice',
                'description' => 'Fresh carrot juice, rich in vitamin A, 500ml',
                'price' => 25000,
                'discount' => 10,
                'category' => 'Vegetables',
                'is_active' => true
            ],
            [
                'name' => 'Tomato Juice',
                'description' => 'Fresh tomato juice with natural lycopene, 500ml',
                'price' => 20000,
                'discount' => 15,
                'category' => 'Vegetables',
                'is_active' => true
            ],
            [
                'name' => 'Spinach Green Juice',
                'description' => 'Healthy spinach juice packed with iron, 500ml',
                'price' => 22000,
                'discount' => 0,
                'category' => 'Vegetables',
                'is_active' => true
            ],
            [
                'name' => 'Beetroot Juice',
                'description' => 'Natural beetroot juice for energy boost, 500ml',
                'price' => 28000,
                'discount' => 20,
                'category' => 'Vegetables',
                'is_active' => true
            ],
            [
                'name' => 'Cucumber Mint Juice',
                'description' => 'Refreshing cucumber with mint, 500ml',
                'price' => 18000,
                'discount' => 10,
                'category' => 'Vegetables',
                'is_active' => true
            ],
            [
                'name' => 'Orange Juice',
                'description' => 'Fresh squeezed orange juice, vitamin C rich, 500ml',
                'price' => 23000,
                'discount' => 15,
                'category' => 'Fruits',
                'is_active' => true
            ],
            [
                'name' => 'Apple Juice',
                'description' => 'Sweet apple juice without added sugar, 500ml',
                'price' => 24000,
                'discount' => 10,
                'category' => 'Fruits',
                'is_active' => true
            ],
            [
                'name' => 'Watermelon Juice',
                'description' => 'Hydrating watermelon juice, 500ml',
                'price' => 20000,
                'discount' => 0,
                'category' => 'Fruits',
                'is_active' => true
            ],
            [
                'name' => 'Mango Juice',
                'description' => 'Tropical mango juice, sweet and fresh, 500ml',
                'price' => 26000,
                'discount' => 20,
                'category' => 'Fruits',
                'is_active' => true
            ],
            [
                'name' => 'Strawberry Juice',
                'description' => 'Fresh strawberry juice with antioxidants, 500ml',
                'price' => 30000,
                'discount' => 25,
                'category' => 'Fruits',
                'is_active' => true
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
