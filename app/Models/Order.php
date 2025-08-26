<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Tambahkan 'order_type' ke dalam fillable
    protected $fillable = [
        'user_id',
        'order_type', // <-- TAMBAHKAN INI
        'order_code',
        'total_amount',
        'shipping_address',
        'payment_method',
        'payment_proof',
        'status',
    ];

    // Definisikan relasi-relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}