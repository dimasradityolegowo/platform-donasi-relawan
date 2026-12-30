<?php

use App\Http\Controllers\ActivityScheduleController;
use App\Http\Controllers\CampaignerDocumentationController;
use App\Http\Controllers\CampaignerRegistrationController;
use App\Http\Controllers\CampaignerScheduleController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\VolunteerDataController;
use App\Http\Controllers\VolunteerRegistrationController;
use Illuminate\Support\Facades\Route;

// Modul Relawan (Dede). Di-require dari web.php di dalam grup 'auth'.

// ===== Sisi relawan =====
Route::middleware('role:relawan')
    ->prefix('relawan')
    ->name('relawan.')
    ->group(function () {
        Route::get('/pendaftaran', [VolunteerRegistrationController::class, 'index'])
            ->name('pendaftaran.index');

        Route::get('/kampanye/{campaign}/daftar', [VolunteerRegistrationController::class, 'create'])
            ->name('pendaftaran.create');

        Route::post('/kampanye/{campaign}/daftar', [VolunteerRegistrationController::class, 'store'])
            ->name('pendaftaran.store');

        Route::get('/jadwal', [ActivityScheduleController::class, 'index'])
            ->name('jadwal.index');

        Route::get('/galeri', [DocumentationController::class, 'index'])
            ->name('galeri.index');
    });

// ===== Sisi campaigner (kelola relawan di kampanye miliknya) =====
Route::middleware('role:campaigner')
    ->prefix('campaigner/relawan')
    ->name('campaigner.relawan.')
    ->group(function () {
        // Persetujuan pendaftaran
        Route::get('/pendaftaran', [CampaignerRegistrationController::class, 'index'])
            ->name('pendaftaran.index');
        Route::patch('/pendaftaran/{registration}/setujui', [CampaignerRegistrationController::class, 'approve'])
            ->name('pendaftaran.approve');
        Route::patch('/pendaftaran/{registration}/tolak', [CampaignerRegistrationController::class, 'reject'])
            ->name('pendaftaran.reject');

        // Data relawan
        Route::get('/data', [VolunteerDataController::class, 'index'])
            ->name('data.index');
        Route::get('/data/{registration}/edit', [VolunteerDataController::class, 'edit'])
            ->name('data.edit');
        Route::put('/data/{registration}', [VolunteerDataController::class, 'update'])
            ->name('data.update');
        Route::delete('/data/{registration}', [VolunteerDataController::class, 'destroy'])
            ->name('data.destroy');

        // Jadwal kegiatan
        Route::get('/jadwal', [CampaignerScheduleController::class, 'index'])
            ->name('jadwal.index');
        Route::post('/jadwal', [CampaignerScheduleController::class, 'store'])
            ->name('jadwal.store');
        Route::get('/jadwal/{schedule}/edit', [CampaignerScheduleController::class, 'edit'])
            ->name('jadwal.edit');
        Route::put('/jadwal/{schedule}', [CampaignerScheduleController::class, 'update'])
            ->name('jadwal.update');
        Route::delete('/jadwal/{schedule}', [CampaignerScheduleController::class, 'destroy'])
            ->name('jadwal.destroy');

        // Foto dokumentasi
        Route::get('/dokumentasi', [CampaignerDocumentationController::class, 'index'])
            ->name('dokumentasi.index');
        Route::post('/dokumentasi', [CampaignerDocumentationController::class, 'store'])
            ->name('dokumentasi.store');
        Route::delete('/dokumentasi/{documentation}', [CampaignerDocumentationController::class, 'destroy'])
            ->name('dokumentasi.destroy');
    });

require __DIR__.'/sertifikat.php';
