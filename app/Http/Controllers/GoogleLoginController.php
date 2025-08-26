<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleLoginController extends Controller
{
    // Mengarahkan user ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Menerima data user dari Google setelah login berhasil
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari user di database berdasarkan google_id, jika tidak ada, buat baru
            $user = User::updateOrCreate(
                [
                    'google_id' => $googleUser->getId(),
                ],
                [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(24)), // Buat password acak
                    'is_verified' => true, // User dari Google dianggap sudah terverifikasi
                ]
            );

            // Login-kan user tersebut ke sistem kita
            Auth::login($user);

            // Arahkan ke dashboard
            return redirect('/dashboard');


            } catch (\Exception $e) {
                // Hentikan eksekusi dan tampilkan pesan error yang sebenarnya
                return redirect('/login')->with('error', 'Gagal login menggunakan Google. Silakan coba lagi.');
            }

    }
}