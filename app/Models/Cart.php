<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // TAMBAHKAN BLOK INI UNTUK MENGIZINKAN MASS ASSIGNMENT
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /**
     * Definisikan relasi ke model Product.
     * Setiap item keranjang pasti memiliki satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Definisikan relasi ke model User.
     * Setiap item keranjang dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}