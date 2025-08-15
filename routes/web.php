<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('landing');
});

Route::post('/login', [AuthController::class, 'login']);

Route::get('/rekomendasi', function () {
    return view('hlmn_rekomendasi');
})->name('halaman.rekomendasi');

Route::post('/proses-rekomendasi', function (Illuminate\Http\Request $request) {
    // Logika untuk memproses rekomendasi akan ditambahkan nanti
    $hasilRekomendasi = "Hasil rekomendasi akan ditampilkan di sini berdasarkan input.";
    return view('hlmn_rekomendasi', compact('hasilRekomendasi'));
})->name('proses.rekomendasi');
