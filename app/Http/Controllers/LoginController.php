<?php

namespace App\Http\Controllers; // <-- PERBAIKAN DI SINI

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
        $credentials = $request->validate([
            'nim' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek role user yang login
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('admin/dashboard');
            }

            // Jika bukan admin, arahkan ke beranda pemilih
            return redirect()->intended('/beranda');
        }

        return back()->withErrors([
            'nim' => 'NIM atau Password yang dimasukkan tidak cocok.',
        ])->onlyInput('nim');
    }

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