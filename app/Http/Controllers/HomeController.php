<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
public function index(Request $request)
    {
    // Produk Best Seller tidak akan terpengaruh oleh pencarian
    $bestSellers = Product::where('is_best_seller', true)->latest()->take(4)->get();

    // 1. Mulai query dasar untuk produk
    $productQuery = Product::query();

    // 2. Jika ada input pencarian, tambahkan kondisi 'where'
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $productQuery->where('name', 'like', '%' . $searchTerm . '%')
                     ->orWhere('description', 'like', '%' . $searchTerm . '%');
    }

    // 3. Lanjutkan query dengan urutan dan paginasi
    //    PENTING: appends() akan memastikan parameter ?search=... tetap ada saat pindah halaman paginasi
    $products = $productQuery->latest()->paginate(8)->appends($request->only('search'));

    // 4. Kirim data ke view
    return view('home', compact('bestSellers', 'products'));
    }
}