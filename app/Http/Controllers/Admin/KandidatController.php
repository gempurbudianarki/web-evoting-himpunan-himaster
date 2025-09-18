<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Kandidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KandidatController extends Controller
{
    public function index(Request $request)
    {
        $jabatanId = $request->query('jabatan_id');
        $jabatan = Jabatan::with('pemilihan')->findOrFail($jabatanId);
        $semua_kandidat = Kandidat::where('jabatan_id', $jabatanId)->get();
        return view('admin.kandidat.index', compact('jabatan', 'semua_kandidat'));
    }

    public function create(Request $request)
    {
        $jabatanId = $request->query('jabatan_id');
        return view('admin.kandidat.create', ['jabatan_id' => $jabatanId]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jabatan_id' => 'required|exists:jabatan,id',
            'nama_kandidat' => 'required|string|max:255',
            'visi_misi' => 'nullable|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('kandidat', 'public');
            $validated['foto'] = $path;
        }

        Kandidat::create($validated);

        return redirect()->route('kandidat.index', ['jabatan_id' => $request->jabatan_id])
                         ->with('success', 'Kandidat baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kandidat.
     */
    public function edit(Kandidat $kandidat)
    {
        return view('admin.kandidat.edit', compact('kandidat'));
    }

    /**
     * Mengupdate data kandidat di database.
     */
    public function update(Request $request, Kandidat $kandidat)
    {
        $validated = $request->validate([
            'nama_kandidat' => 'required|string|max:255',
            'visi_misi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Foto opsional saat update
        ]);

        // Cek jika ada foto baru yang diupload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($kandidat->foto) {
                Storage::disk('public')->delete($kandidat->foto);
            }
            // Simpan foto baru
            $path = $request->file('foto')->store('kandidat', 'public');
            $validated['foto'] = $path;
        }

        $kandidat->update($validated);

        return redirect()->route('kandidat.index', ['jabatan_id' => $kandidat->jabatan_id])
                         ->with('success', 'Data kandidat berhasil diupdate.');
    }

    /**
     * Menghapus data kandidat dari database.
     */
    public function destroy(Kandidat $kandidat)
    {
        $jabatanId = $kandidat->jabatan_id;

        // Hapus file foto dari storage
        if ($kandidat->foto) {
            Storage::disk('public')->delete($kandidat->foto);
        }

        $kandidat->delete();

        return redirect()->route('kandidat.index', ['jabatan_id' => $jabatanId])
                         ->with('success', 'Data kandidat berhasil dihapus.');
    }
}