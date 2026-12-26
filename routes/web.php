<?php

use App\Http\Controllers\LaporBanjirController;
use App\Http\Controllers\LokalKoneksiController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/lapor'));

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/lapor', [LaporBanjirController::class, 'create']);
Route::post('/lapor', [LaporBanjirController::class, 'store']);
Route::get('/lapor/daftar', [LaporBanjirController::class, 'index']);

Route::get('/lokalkoneksi', [LokalKoneksiController::class, 'index']);
Route::get('/lokalkoneksi/pesan', [LokalKoneksiController::class, 'create']);
Route::post('/lokalkoneksi/pesan', [LokalKoneksiController::class, 'store']);
