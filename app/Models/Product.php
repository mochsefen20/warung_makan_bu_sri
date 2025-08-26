<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category; // <-- TAMBAHKAN BARIS INI

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'price',
        'stock',
        'is_best_seller',
    ];

    // Definisikan relasi ke model Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}