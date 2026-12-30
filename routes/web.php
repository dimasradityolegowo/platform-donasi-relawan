<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonasiController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Registrasi dan Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Modul Donasi - Rafa
    Route::get('/kampanye', function () {
        return view('kampanye');
    })->name('kampanye');

    // Detail Kampanye
    Route::get('/detail-kampanye', function () {
        return view('detail-kampanye');
    })->name('detail-kampanye');

    // Formulir Donasi
    Route::get('/form-donasi', function () {
        return view('form-donasi');
    })->name('form-donasi');

    // Proses penyimpanan donasi
    Route::post('/form-donasi', [DonasiController::class, 'store'])
        ->name('donasi.store');

    // Riwayat Donasi
    Route::get('/riwayat-donasi', [DonasiController::class, 'riwayat'])
        ->name('riwayat-donasi');

    // Admin
    Route::get('/admin', function () {
        return view('admin');
    })->middleware('role:admin')->name('admin');

    // Verifikasi Donasi Admin
    Route::get('/admin/donasi', [DonasiController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.donasi');

    // Export data donatur ke Excel
    Route::get('/admin/donasi/export', [DonasiController::class, 'export'])
        ->middleware('role:admin')
        ->name('admin.donasi.export');

    // Proses verifikasi donasi
    Route::patch('/admin/donasi/{id}/verifikasi', [DonasiController::class, 'verifikasi'])
        ->middleware('role:admin')
        ->name('admin.donasi.verifikasi');

    // Proses penolakan donasi
    Route::patch('/admin/donasi/{id}/tolak', [DonasiController::class, 'tolak'])
        ->middleware('role:admin')
        ->name('admin.donasi.tolak');

    // Campaigner
    Route::get('/campaigner', function () {
        return view('campaigner');
    })->middleware('role:campaigner')->name('campaigner');

    // Donatur
    Route::get('/donatur', function () {
        return view('donatur');
    })->middleware('role:donatur')->name('donatur');

    // Relawan
    Route::get('/relawan', function () {
        return view('relawan');
    })->middleware('role:relawan')->name('relawan');

        // Modul Relawan (Dede)
    require __DIR__.'/relawan.php';

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
