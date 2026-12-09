<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// HAPUS SETELAH UJI
Route::get('/tes-layout', fn () => view('dashboard.index'));
