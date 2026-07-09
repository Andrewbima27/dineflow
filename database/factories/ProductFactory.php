<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            "seller_id" => User::role("seller")->inRandomOrder()->first()->id,

            "category_id" => Category::inRandomOrder()->first()->id,

            "name" => fake()->words(2, true),

            "slug" => Str::slug(fake()->unique()->words(2, true)),

            "description" => fake()->paragraph(),

            "price" => fake()->numberBetween(15000, 150000),

            "stock" => fake()->numberBetween(0, 50),

            "image" =>
                "https://picsum.photos/600/600?random=" .
                fake()->numberBetween(1, 1000),

            "preparation_time" => fake()->numberBetween(10, 60),
        ];
    }
}
