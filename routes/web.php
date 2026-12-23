<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Halaman setelah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

Route::get('/admin', function () {
    return view('admin');
})->middleware('role:admin')->name('admin');

Route::get('/campaigner', function () {
    return view('campaigner');
})->middleware('role:campaigner')->name('campaigner');

Route::get('/donatur', function () {
    return view('donatur');
})->middleware('role:donatur')->name('donatur');

Route::get('/relawan', function () {
    return view('relawan');
})->middleware('role:relawan')->name('relawan');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
