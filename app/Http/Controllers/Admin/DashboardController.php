<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Untuk saat ini, kita hanya akan menampilkan view saja
        return view('admin.dashboard');
    }
}