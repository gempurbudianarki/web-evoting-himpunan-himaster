<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PemilihanController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\KandidatController; // TAMBAHKAN INI

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ... (Rute lainnya tidak berubah) ...
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// == GRUP RUTE ADMIN (WAJIB LOGIN) ==
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('pemilihan', PemilihanController::class);
    Route::resource('jabatan', JabatanController::class);

    // Rute untuk Manajemen Kandidat (CRUD)
    Route::resource('kandidat', KandidatController::class); // TAMBAHKAN INI
});