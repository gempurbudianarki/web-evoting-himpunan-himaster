<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda E-Voting</title>
    @vite('resources/css/app.css')
</head>
<body class="h-full">
<div class="min-h-full">
    <nav class="bg-gray-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <h1 class="text-white font-bold">E-Voting Kampus</h1>
                </div>
                <div class="hidden md:block">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white hover:bg-red-700 rounded-md px-3 py-2 text-sm font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Selamat Datang, {{ Auth::user()->nama }}!</h1>
        </div>
    </header>
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Sesi Pemilihan yang Sedang Berlangsung</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($pemilihan_aktif as $pemilihan)
                    <a href="#" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <h3 class="text-lg font-bold text-indigo-700">{{ $pemilihan->nama_pemilihan }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $pemilihan->deskripsi }}</p>
                        <p class="mt-4 text-xs text-gray-400">
                            Berakhir pada: {{ \Carbon\Carbon::parse($pemilihan->tanggal_selesai)->format('d M Y, H:i') }}
                        </p>
                    </a>
                @empty
                    <div class="col-span-full bg-white p-6 rounded-lg shadow-lg text-center text-gray-500">
                        <p>Saat ini tidak ada sesi pemilihan yang sedang aktif.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>
</div>
</body>
</html>