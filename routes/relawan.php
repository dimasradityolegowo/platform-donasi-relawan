<?php

use App\Http\Controllers\ActivityScheduleController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\VolunteerRegistrationController;
use Illuminate\Support\Facades\Route;

// Modul Relawan (Dede). Di-require dari web.php di dalam grup 'auth'.
Route::middleware('role:relawan')
    ->prefix('relawan')
    ->name('relawan.')
    ->group(function () {

        // Daftar pendaftaran milik relawan yang login
        Route::get('/pendaftaran', [VolunteerRegistrationController::class, 'index'])
            ->name('pendaftaran.index');

        // Form dan proses daftar relawan ke satu kampanye
        Route::get('/kampanye/{campaign}/daftar', [VolunteerRegistrationController::class, 'create'])
            ->name('pendaftaran.create');

        Route::post('/kampanye/{campaign}/daftar', [VolunteerRegistrationController::class, 'store'])
            ->name('pendaftaran.store');

        // Jadwal kegiatan dari kampanye yang pendaftarannya sudah disetujui
        Route::get('/jadwal', [ActivityScheduleController::class, 'index'])
            ->name('jadwal.index');

        // Galeri dokumentasi dari kampanye yang pendaftarannya sudah disetujui
        Route::get('/galeri', [DocumentationController::class, 'index'])
            ->name('galeri.index');
    });
