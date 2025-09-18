<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function index()
    {
        return view('login');
    }

    /**
     * Menangani proses autentikasi (login).
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // 1. Validasi input dari form
        $credentials = $request->validate([
            'nim' => ['required'],
            'password' => ['required'],
        ]);

        // 2. Coba untuk login
        if (Auth::attempt($credentials)) {
            // 3. Jika berhasil, regenerate session & redirect ke dashboard
            $request->session()->regenerate();

            return redirect()->intended('admin/dashboard');
        }

        // 4. Jika gagal, kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'nim' => 'NIM atau Password yang dimasukkan tidak cocok.',
        ])->onlyInput('nim');
    }

    // FUNGSI BARU UNTUK LOGOUT
    /**
     * Menangani proses logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}