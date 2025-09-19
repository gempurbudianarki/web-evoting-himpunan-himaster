<?php

namespace App\Http\Controllers; // <-- Perhatikan backslash

use App\Models\Pemilihan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PemilihController extends Controller
{
    /**
     * Menampilkan halaman beranda untuk pemilih.
     */
    public function index()
    {
        // Ambil waktu saat ini
        $sekarang = Carbon::now();

        // Cari sesi pemilihan yang jadwalnya sedang berlangsung
        $pemilihan_aktif = Pemilihan::where('tanggal_mulai', '<=', $sekarang)
                                      ->where('tanggal_selesai', '>=', $sekarang)
                                      ->get();

        // Kirim data ke view
        return view('beranda', ['pemilihan_aktif' => $pemilihan_aktif]);
    }
}