<?php

use App\Http\Controllers\LaporBanjirController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\SmartTrafficController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/lapor'));

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/lapor', [LaporBanjirController::class, 'create']);
Route::post('/lapor', [LaporBanjirController::class, 'store']);
Route::get('/lapor/daftar', [LaporBanjirController::class, 'index']);

Route::get('/smarttraffic', [SmartTrafficController::class, 'index']);
Route::get('/smarttraffic/lapor', [SmartTrafficController::class, 'create']);
Route::post('/smarttraffic/lapor', [SmartTrafficController::class, 'store']);
