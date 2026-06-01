<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pizza',
            'Burger',
            'Sushi',
            'Coffee',
            'Dessert',
            'Noodles',
        ];

        foreach ($categories as $category) {

            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }
    }
}