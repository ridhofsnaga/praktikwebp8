<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index']);

// Rute untuk menampilkan daftar mahasiswa (Read)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Rute untuk menampilkan form tambah mahasiswa
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);

// Rute untuk memproses penyimpanan data mahasiswa (Create)
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);