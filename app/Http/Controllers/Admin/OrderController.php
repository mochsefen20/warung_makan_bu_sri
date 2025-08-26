<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Transaction;

class OrderController extends Controller
{
    // Menampilkan daftar semua pesanan
    public function index()
    {
        // Ambil pesanan dengan data user terkait untuk ditampilkan
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    // Menampilkan detail satu pesanan
    public function show(Order $order)
    {
        // Ambil detail pesanan beserta produk-produknya
        $order->load('user', 'details.product');
        return view('admin.orders.show', compact('order'));
    }
    public function updateStatus(Request $request, Order $order)
    {
        // 1. Validasi status baru
        $request->validate([
            'status' => 'required|string',
        ]);

        // 2. Update status pesanan
        $order->update(['status' => $request->status]);

        // 3. Jika statusnya "selesai", catat transaksi pemasukan
        if ($request->status === 'selesai') {
            Transaction::create([
                'order_id' => $order->id,
                'type' => 'pemasukan',
                'amount' => $order->total_amount,
                'description' => 'Pemasukan dari pesanan ' . $order->order_code,
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}