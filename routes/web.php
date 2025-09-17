<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController; // Pindahkan ke atas

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('login'); // Tambahkan ->name('login')
Route::post('/login', [LoginController::class, 'authenticate']);