<?php

// PERHATIKAN BARIS INI, GUNAKAN BACKSLASH '\'
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pemilihan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request)
    {
        $pemilihanId = $request->query('pemilihan_id');
        $pemilihan = Pemilihan::findOrFail($pemilihanId);
        $semua_jabatan = Jabatan::where('pemilihan_id', $pemilihanId)->get();
        return view('admin.jabatan.index', compact('pemilihan', 'semua_jabatan'));
    }

    public function create(Request $request)
    {
        $pemilihanId = $request->query('pemilihan_id');
        return view('admin.jabatan.create', ['pemilihan_id' => $pemilihanId]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'pemilihan_id' => 'required|exists:pemilihan,id',
        ]);
        Jabatan::create($request->all());
        return redirect()->route('jabatan.index', ['pemilihan_id' => $request->pemilihan_id])
                         ->with('success', 'Jabatan baru berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('admin.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
        ]);
        $jabatan->update($request->all());
        return redirect()->route('jabatan.index', ['pemilihan_id' => $jabatan->pemilihan_id])
                         ->with('success', 'Data jabatan berhasil diupdate.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $pemilihanId = $jabatan->pemilihan_id;
        $jabatan->delete();
        return redirect()->route('jabatan.index', ['pemilihan_id' => $pemilihanId])
                         ->with('success', 'Data jabatan berhasil dihapus.');
    }
}