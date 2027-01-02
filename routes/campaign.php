<?php

use App\Http\Controllers\CampaignController as C;
use Illuminate\Support\Facades\Route;

Route::get('/campaigns', [C::class, 'index'])->name('campaigns.index');

Route::middleware('auth')->group(function () {
    Route::get('/my-campaigns', [C::class, 'mine'])->name('campaigns.mine');
    Route::resource('campaigns', C::class)->except(['index', 'show']);
    Route::post('/campaigns/{campaign}/updates', [C::class, 'storeUpdate'])->name('campaigns.updates.store');
});

// harus di bawah agar /campaigns/create tidak terbaca sebagai {campaign}
Route::get('/campaigns/{campaign}', [C::class, 'show'])->name('campaigns.show');
