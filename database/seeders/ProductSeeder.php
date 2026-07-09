<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::role("seller")->first();

        $products = [
            [
                "name" => "Japanese Sushi",
                "category" => "Japanese Food",
                "price" => 85000,
                "stock" => 12,
            ],

            [
                "name" => "Spicy Ramen",
                "category" => "Japanese Food",
                "price" => 65000,
                "stock" => 15,
            ],

            [
                "name" => "Cheese Burger",
                "category" => "Fast Food",
                "price" => 45000,
                "stock" => 20,
            ],

            [
                "name" => "Pepperoni Pizza",
                "category" => "Fast Food",
                "price" => 95000,
                "stock" => 10,
            ],

            [
                "name" => "Matcha Latte",
                "category" => "Coffee",
                "price" => 35000,
                "stock" => 30,
            ],

            [
                "name" => "Ice Americano",
                "category" => "Coffee",
                "price" => 28000,
                "stock" => 25,
            ],

            [
                "name" => "Chocolate Croissant",
                "category" => "Dessert",
                "price" => 32000,
                "stock" => 18,
            ],

            [
                "name" => "Strawberry Cheesecake",
                "category" => "Dessert",
                "price" => 55000,
                "stock" => 8,
            ],

            [
                "name" => "Healthy Salad Bowl",
                "category" => "Healthy Food",
                "price" => 48000,
                "stock" => 14,
            ],

            [
                "name" => "Avocado Toast",
                "category" => "Healthy Food",
                "price" => 52000,
                "stock" => 9,
            ],

            [
                "name" => "Fresh Lemon Tea",
                "category" => "Drinks",
                "price" => 22000,
                "stock" => 40,
            ],

            [
                "name" => "Mango Smoothie",
                "category" => "Drinks",
                "price" => 38000,
                "stock" => 16,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where("name", $item["category"])->first();

            Product::create([
                "seller_id" => $seller->id,

                "category_id" => $category->id,

                "name" => $item["name"],

                "slug" => Str::slug($item["name"]),

                "description" =>
                    $item["name"] .
                    " is one of the best menu selections at DineFlow marketplace.",

                "price" => $item["price"],

                "stock" => $item["stock"],

                "image" =>
                    "https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop",

                "preparation_time" => rand(10, 45),
            ]);
        }
    }
}
