<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'category_id' => 1, // Makanan Utama
            'name' => 'Nasi Goreng Spesial',
            'slug' => Str::slug('Nasi Goreng Spesial'),
            'description' => 'Nasi goreng dengan telur, ayam, dan sosis.',
            'image' => 'images/nasi-goreng.jpg', // Path contoh
            'price' => 18000,
            'stock' => 50,
            'is_best_seller' => true,
        ]);

        Product::create([
            'category_id' => 1, // Makanan Utama
            'name' => 'Ayam Bakar Madu',
            'slug' => Str::slug('Ayam Bakar Madu'),
            'description' => 'Ayam bakar lezat dengan olesan madu spesial.',
            'image' => 'images/ayam-bakar.jpg',
            'price' => 25000,
            'stock' => 30,
            'is_best_seller' => true,
        ]);

        Product::create([
            'category_id' => 2, // Minuman
            'name' => 'Es Teh Manis',
            'slug' => Str::slug('Es Teh Manis'),
            'description' => 'Es teh segar penghilang dahaga.',
            'image' => 'images/es-teh.jpg',
            'price' => 5000,
            'stock' => 100,
            'is_best_seller' => false,
        ]);
    }
}