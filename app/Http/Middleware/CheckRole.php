<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan Auth di-import
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles Daftar role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek dulu apakah user sudah login.
        if (!Auth::check()) {
            return redirect('login'); // Jika belum, arahkan ke halaman login.
        }

        // 2. Ambil role dari user yang sedang login.
        $userRole = Auth::user()->role;

        // 3. Cek apakah role user tersebut ada di dalam daftar $roles yang diizinkan.
        if (!in_array($userRole, $roles)) {
            // Jika tidak diizinkan, tampilkan halaman error 403 (Akses Ditolak).
            abort(403, 'AKSES DITOLAK. ANDA TIDAK MEMILIKI HAK AKSES.');
        }

        // 4. Jika diizinkan, lanjutkan request ke halaman tujuan.
        return $next($request);
    }
}