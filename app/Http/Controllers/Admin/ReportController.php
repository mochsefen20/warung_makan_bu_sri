<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data transaksi untuk ditampilkan di tabel, urutkan dari yang terbaru
        $transactions = Transaction::latest()->paginate(20);

        // 2. Hitung Total Pemasukan
        $totalPemasukan = Transaction::where('type', 'pemasukan')->sum('amount');

        // 3. Hitung Total Pengeluaran (saat ini akan 0, tapi sudah siap untuk nanti)
        $totalPengeluaran = Transaction::where('type', 'pengeluaran')->sum('amount');

        // 4. Hitung Laba Bersih
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        // 5. Kirim semua data ke view
        return view('admin.reports.index', compact(
            'transactions', 
            'totalPemasukan', 
            'totalPengeluaran', 
            'labaBersih'
        ));
    }
}