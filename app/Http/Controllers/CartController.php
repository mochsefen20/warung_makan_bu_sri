<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        // Cek stok produk
        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis!');
        }

        // Dapatkan user ID yang sedang login
        $userId = Auth::id();

        // Cek apakah produk ini sudah ada di keranjang user
        $cartItem = Cart::where('user_id', $userId)
                        ->where('product_id', $product->id)
                        ->first();

        if ($cartItem) {
            // Jika sudah ada, tambahkan quantity-nya
            $cartItem->increment('quantity');
        } else {
            // Jika belum ada, buat entri baru di keranjang
            Cart::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }
        

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }
    public function index()
    {
        $userId = Auth::id();

        // Ambil item keranjang milik user, beserta data produk terkait (eager loading)
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        // Hitung total harga
        $totalPrice = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'totalPrice'));
    }
    public function update(Request $request, Cart $cart)
    {
        // Keamanan: Pastikan user yang login adalah pemilik item keranjang ini
        if (Auth::id() !== $cart->user_id) {
            abort(403, 'AKSES DITOLAK');
        }

        // Validasi: kuantitas harus angka, minimal 1
        $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        // Cek stok produk
        if ($cart->product->stock < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi!');
        }

        // Update kuantitas
        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Kuantitas produk berhasil diperbarui.');
    }

    public function remove(Cart $cart)
    {
        // Keamanan: Pastikan user yang login adalah pemilik item keranjang ini
        if (Auth::id() !== $cart->user_id) {
            abort(403, 'AKSES DITOLAK');
        }

        // Hapus item dari keranjang
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}