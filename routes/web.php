<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PemilihController; // <-- TAMBAHAN BARU
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PemilihanController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\KandidatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// == RUTE AUTENTIKASI ==
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// == RUTE UNTUK PEMILIH (WAJIB LOGIN) ==
Route::get('/beranda', [PemilihController::class, 'index'])->middleware('auth')->name('beranda'); // <-- TAMBAHAN BARU

// == GRUP RUTE ADMIN (WAJIB LOGIN) ==
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('pemilihan', PemilihanController::class);
    Route::resource('jabatan', JabatanController::class);
    Route::resource('kandidat', KandidatController::class);
});