<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::pattern('permintaan', '[0-9]+');
Route::pattern('lampiran', '[0-9]+');

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(PermintaanController::class)->group(function () {
        Route::get('/permintaan', 'index')->name('permintaan.index');
        Route::get('/permintaan/data', 'data')->name('permintaan.data');

        Route::middleware('peran:operator')->group(function () {
            Route::get('/permintaan/create', 'create')->name('permintaan.create');
            Route::post('/permintaan', 'store')->name('permintaan.store');
            Route::get('/permintaan/{permintaan}/edit', 'edit')->name('permintaan.edit');
            Route::put('/permintaan/{permintaan}', 'update')->name('permintaan.update');
            Route::delete('/permintaan/{permintaan}', 'destroy')->name('permintaan.destroy');
        });

        Route::get('/permintaan/{permintaan}', 'show')->name('permintaan.show');
        Route::post('/permintaan/{permintaan}/status', 'ubahStatus')->name('permintaan.status');
        Route::post('/permintaan/{permintaan}/catatan', 'catatProgres')->name('permintaan.catatan');
        Route::get('/lampiran/{lampiran}', 'unduh')->name('lampiran.unduh');
    });
});
