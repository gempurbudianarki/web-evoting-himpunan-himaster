<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kandidat</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full">
<div class="min-h-full">
    <nav class="bg-gray-800">{{-- Navbar --}}</nav>
    <header class="bg-white shadow">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Edit Kandidat</h1>
        </div>
    </header>

    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <form action="{{ route('kandidat.update', $kandidat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nama_kandidat" class="block text-sm font-medium text-gray-700">Nama Kandidat</label>
                        <input type="text" name="nama_kandidat" id="nama_kandidat" value="{{ old('nama_kandidat', $kandidat->nama_kandidat) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('nama_kandidat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="block text-sm font-medium text-gray-700">Ganti Foto (Opsional)</label>
                        <div class="mt-2">
                            <img src="{{ Storage::url($kandidat->foto) }}" alt="Foto saat ini" class="h-24 w-24 rounded-full object-cover">
                        </div>
                        <input type="file" name="foto" id="foto" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="visi_misi" class="block text-sm font-medium text-gray-700">Visi & Misi (Opsional)</label>
                        <textarea name="visi_misi" id="visi_misi" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('visi_misi', $kandidat->visi_misi) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('kandidat.index', ['jabatan_id' => $kandidat->jabatan_id]) }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <button type="submit" class="bg-indigo-600 text-white hover:bg-indigo-700 rounded-md px-4 py-2 text-sm font-semibold">
                            Update Kandidat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>