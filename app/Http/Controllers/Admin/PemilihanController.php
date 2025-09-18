<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemilihan;
use Illuminate\Http\Request;

class PemilihanController extends Controller
{
    // ... (fungsi index, create, store, edit, update tidak berubah) ...
    public function index()
    {
        $semua_pemilihan = Pemilihan::latest()->get();
        return view('admin.pemilihan.index', ['semua_pemilihan' => $semua_pemilihan]);
    }

    public function create()
    {
        return view('admin.pemilihan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilihan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        Pemilihan::create($request->all());
        return redirect()->route('pemilihan.index')->with('success', 'Sesi pemilihan baru berhasil dibuat.');
    }

    public function edit(Pemilihan $pemilihan)
    {
        return view('admin.pemilihan.edit', ['pemilihan' => $pemilihan]);
    }

    public function update(Request $request, Pemilihan $pemilihan)
    {
        $request->validate([
            'nama_pemilihan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        $pemilihan->update($request->all());
        return redirect()->route('pemilihan.index')->with('success', 'Data pemilihan berhasil diupdate.');
    }


    /**
     * Menghapus data dari database.
     */
    public function destroy(Pemilihan $pemilihan)
    {
        $pemilihan->delete();
        return redirect()->route('pemilihan.index')->with('success', 'Data pemilihan berhasil dihapus.');
    }
}