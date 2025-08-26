<?php

use Illuminate\Support\Facades\Route;

// Controller Publik
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;      // <-- INI SOLUSI MASALAH #1
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleLoginController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController; // Kita beri alias agar tidak bentrok
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE PUBLIK (Bisa diakses semua orang) ---

// Halaman Utama (Homepage), ini yang benar. Yang duplikat sudah dihapus.
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Detail Produk
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Rute Login Google
Route::get('auth/google/redirect', [GoogleLoginController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');


// --- RUTE YANG MEMBUTUHKAN LOGIN (USER & ADMIN) ---
Route::middleware('auth')->group(function () {
    // Dashboard standar dari Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang Belanja
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Riwayat Pesanan User
    Route::get('my-orders', [UserOrderController::class, 'index'])->name('my-orders.index');
    Route::get('my-orders/{order}', [UserOrderController::class, 'show'])->name('my-orders.show');
    Route::post('my-orders/{order}/upload-proof', [UserOrderController::class, 'uploadProof'])->name('my-orders.upload-proof');
});


// --- RUTE KHUSUS ADMIN ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    // Menggunakan ProductController yang sudah diberi alias AdminProductController
    Route::resource('products', AdminProductController::class);

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/verify', [UserController::class, 'verify'])->name('users.verify');

    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

// File rute autentikasi dari Breeze
require __DIR__.'/auth.php';