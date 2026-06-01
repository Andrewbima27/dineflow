<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Demo Seller',
            'email' => 'seller@dineflow.test',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('seller');
    }
}