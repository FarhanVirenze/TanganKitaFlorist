<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Owner
        User::create([
            'name' => 'Owner',
            'email' => 'owner@tangankita.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'phone' => '081234567890',
        ]);

        // Florist
        User::create([
            'name' => 'Florist',
            'email' => 'florist@tangankita.com',
            'password' => Hash::make('password'),
            'role' => 'florist',
            'phone' => '081234567891',
        ]);

        // Customer
        User::create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567892',
        ]);
    }
}
