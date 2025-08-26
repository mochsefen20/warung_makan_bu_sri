<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user.
     */
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Memverifikasi akun user.
     */
    public function verify(User $user)
    {
        // Mengubah status is_verified menjadi true
        $user->is_verified = true;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diverifikasi.');
    }
}