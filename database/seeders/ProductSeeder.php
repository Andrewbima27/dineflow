<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $foods = [
            [
                'name' => 'Pepperoni Pizza',
                'category' => 'Pizza',
                'price' => 89000,
            ],
            [
                'name' => 'Cheese Burger',
                'category' => 'Burger',
                'price' => 65000,
            ],
            [
                'name' => 'Japanese Sushi',
                'category' => 'Sushi',
                'price' => 120000,
            ],
        ];

        foreach ($foods as $food) {

            Product::create([
                'seller_id' => $user->id,
                'category_id' => Category::inRandomOrder()->first()->id,
                'name' => $food['name'],
                'slug' => Str::slug($food['name']),
                'description' => 'Premium delicious food for modern customers.',
                'price' => $food['price'],
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=1200&auto=format&fit=crop',
                'is_active' => true,
            ]);

        }
    }
}