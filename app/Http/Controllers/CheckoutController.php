<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderDetail;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        // Jika keranjang kosong, redirect ke halaman utama
        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong, silakan belanja dulu.');
        }

        $totalPrice = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.index', compact('cartItems', 'totalPrice'));
    }
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'order_type' => 'required|in:dine_in,delivery',
            'shipping_address' => 'required_if:order_type,delivery|nullable|string',
            'payment_method' => 'required|string',
        ]);
    
        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();
    
        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }
    
        $order = DB::transaction(function () use ($request, $cartItems, $userId) {
            $totalPrice = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
    
            $order = Order::create([
                'user_id' => $userId,
                'order_type' => $request->order_type, // <-- Simpan metode pemesanan
                'order_code' => 'WM-' . time(),
                'total_amount' => $totalPrice,
                'shipping_address' => $request->order_type == 'delivery' ? $request->shipping_address : null,
                'payment_method' => $request->payment_method,
                // Status awal baru sesuai alur Anda
                'status' => 'menunggu_konfirmasi', 
            ]);
    
            foreach ($cartItems as $item) {
                // Kurangi stok saat pesanan dibuat
                $product = $item->product;
                if ($product->stock < $item->quantity) {
                    // Jika stok tidak cukup, batalkan transaksi
                    throw new \Exception('Stok untuk produk ' . $product->name . ' tidak mencukupi.');
                }
                $product->decrement('stock', $item->quantity);
    
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }
    
            Cart::where('user_id', $userId)->delete();
    
            return $order;
        });
    
        return redirect()->route('checkout.success', $order->id);
    }    
    
    public function success(Order $order)
    {
        // Keamanan: pastikan hanya pemilik order yang bisa melihat halaman ini
        if (Auth::id() !== $order->user_id) {
            abort(404); // Tampilkan not found agar tidak bocor
        }

        return view('checkout.success', compact('order'));
    }
}