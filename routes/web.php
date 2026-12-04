<?php

use App\Http\Controllers\GuruController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');
