<?php
use App\HTTP\Controllers\BukuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('landingPage');
});

// menghubungkan URL ke Controller atau View.

Route::get('/admin', [MahasiswaController::class, 'create']);
Route::post('/admin', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);

Route::resource('buku', BukuController::class);