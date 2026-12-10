<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::controller(PermintaanController::class)->group(function () {
        Route::get('/permintaan', 'index');
        Route::post('/permintaan', 'store');
        Route::get('/permintaan/{id}', 'show')->whereNumber('id');
        Route::post('/permintaan/{id}/status', 'ubahStatus')->whereNumber('id');
    });
});
