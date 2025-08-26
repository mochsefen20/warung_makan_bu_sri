<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Makanan Utama',
            'slug' => Str::slug('Makanan Utama'),
        ]);

        Category::create([
            'name' => 'Minuman',
            'slug' => Str::slug('Minuman'),
        ]);

        Category::create([
            'name' => 'Cemilan',
            'slug' => Str::slug('Cemilan'),
        ]);
    }
}