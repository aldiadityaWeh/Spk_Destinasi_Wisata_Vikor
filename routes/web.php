<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\VikorController;
use Illuminate\Support\Facades\Route;

// Area Tamu (Login)
Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Area Admin (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master
    Route::resource('destinasi', DestinasiController::class)->except(['show']);
    Route::post('/kriteria/normalisasi', [KriteriaController::class, 'normalisasi'])->name('kriteria.normalisasi');
    Route::resource('kriteria', KriteriaController::class)->parameters(['kriteria' => 'kriteria'])->except(['show']);

    // Matriks Penilaian
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');

    // Perhitungan & Export VIKOR
    Route::get('/vikor', [VikorController::class, 'index'])->name('vikor.index');
    Route::get('/hasil-perhitungan', [VikorController::class, 'hasil'])->name('vikor.hasil');
    Route::get('/vikor/cetak', [VikorController::class, 'cetak'])->name('vikor.cetak');
    Route::get('/vikor/export-csv', [VikorController::class, 'exportCsv'])->name('vikor.exportCsv');
});
