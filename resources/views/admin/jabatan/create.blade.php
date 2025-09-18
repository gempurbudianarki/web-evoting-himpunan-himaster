<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jabatan Baru</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full">
<div class="min-h-full">
    <nav class="bg-gray-800">
        {{-- Navbar bisa disederhanakan jika perlu, atau copy dari view lain --}}
    </nav>
    <header class="bg-white shadow">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Tambah Jabatan Baru</h1>
        </div>
    </header>

    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <form action="{{ route('jabatan.store') }}" method="POST">
                    @csrf
                    {{-- Input tersembunyi untuk menyimpan ID pemilihan --}}
                    <input type="hidden" name="pemilihan_id" value="{{ $pemilihan_id }}">

                    <div class="mb-4">
                        <label for="nama_jabatan" class="block text-sm font-medium text-gray-700">Nama Jabatan</label>
                        <input type="text" name="nama_jabatan" id="nama_jabatan" value="{{ old('nama_jabatan') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                               placeholder="Contoh: Ketua BEM">
                        @error('nama_jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('jabatan.index', ['pemilihan_id' => $pemilihan_id]) }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <button type="submit" class="bg-indigo-600 text-white hover:bg-indigo-700 rounded-md px-4 py-2 text-sm font-semibold">
                            Simpan Jabatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>