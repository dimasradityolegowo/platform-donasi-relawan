<?php

use App\Http\Controllers\CertificateController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:campaigner')->group(function () {
    Route::get('/campaigner/relawan/sertifikat', [CertificateController::class, 'manage'])
        ->name('campaigner.sertifikat.index');
    Route::post('/campaigner/relawan/sertifikat/{registration}', [CertificateController::class, 'store'])
        ->name('campaigner.sertifikat.store');
});

Route::middleware('role:relawan')->group(function () {
    Route::get('/relawan/sertifikat', [CertificateController::class, 'index'])
        ->name('relawan.sertifikat.index');
    Route::get('/relawan/sertifikat/{certificate}/unduh', [CertificateController::class, 'download'])
        ->name('relawan.sertifikat.download');
});
