<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutentifikasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\IzinController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Login (Guest Only)
Route::middleware('guest:pegawai')->group(function () {
    Route::get('/login', [AutentifikasiController::class, 'tampilkanLogin'])->name('login');
    Route::post('/login', [AutentifikasiController::class, 'login'])->name('login.proses');
});

// Route yang memerlukan autentikasi pegawai
Route::middleware('auth:pegawai')->group(function () {
    
    // Logout
    Route::post('/logout', [AutentifikasiController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Presensi
    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])->name('index');
        Route::post('/masuk', [PresensiController::class, 'presensiMasuk'])->name('masuk');
        Route::post('/keluar', [PresensiController::class, 'presensiKeluar'])->name('keluar');
        Route::get('/riwayat', [PresensiController::class, 'riwayat'])->name('riwayat');
    });
    
    // Izin
    Route::resource('izin', IzinController::class)->except(['edit', 'update']);
});