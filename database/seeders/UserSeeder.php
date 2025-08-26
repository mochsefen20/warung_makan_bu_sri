<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat User Admin
        User::create([
            'name' => 'Admin Warung',
            'email' => 'admin@warung.com',
            'password' => Hash::make('password'), // Ganti dengan password aman nanti
            'phone_number' => '081234567890',
            'role' => 'admin',
            'is_verified' => true,
        ]);

        // Membuat User Pembeli
        User::create([
            'name' => 'Budi Pembeli',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'phone_number' => '087654321098',
            'role' => 'user',
            'is_verified' => true,
        ]);
    }
}