<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        $admin = User::create([

            'name' => 'Admin DineFlow',

            'email' => 'admin@dineflow.com',

            'password' => Hash::make('password'),
        ]);

        $admin->assignRole('admin');



        // SELLER
        $seller = User::create([

            'name' => 'Seller DineFlow',

            'email' => 'seller@dineflow.com',

            'password' => Hash::make('password'),
        ]);

        $seller->assignRole('seller');



        // BUYER
        $buyer = User::create([

            'name' => 'Buyer DineFlow',

            'email' => 'buyer@dineflow.com',

            'password' => Hash::make('password'),
        ]);

        $buyer->assignRole('buyer');
    }
}