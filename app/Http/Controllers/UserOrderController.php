<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserOrderController extends Controller
{
    // Menampilkan halaman daftar riwayat pesanan
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        return view('user.orders.index', compact('orders'));
    }

    // Menampilkan halaman detail satu pesanan
    public function show(Order $order)
    {
        // Pastikan user hanya bisa melihat pesanannya sendiri
        if (Auth::id() !== $order->user_id) {
            abort(404);
        }

        // Ambil order beserta detail dan produknya
        $order->load('details.product');

        return view('user.orders.show', compact('order'));
    }

    // Menerima upload bukti pembayaran
    public function uploadProof(Request $request, Order $order)
    {
        // Pastikan user hanya bisa upload untuk pesanannya sendiri
        if (Auth::id() !== $order->user_id) {
            abort(404);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            // Hapus bukti lama jika ada
            if ($order->payment_proof) {
                Storage::disk('public')->delete($order->payment_proof);
            }

            // Simpan file baru dan update path di database
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->update(['payment_proof' => $path]);

            return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}