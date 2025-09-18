<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard admin.
     */
    public function index()
    {
        // Untuk saat ini, kita hanya akan menampilkan view sederhana.
        // Nanti kita bisa tambahkan logika untuk mengambil data dari database.
        return view('admin.dashboard');
    }
}