<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminAuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('admin')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/guru', [GuruController::class, 'index'])
        ->name('guru.index');

    Route::get('/guru/create', [GuruController::class, 'create'])
        ->name('guru.create');

    Route::post('/guru', [GuruController::class, 'store'])
        ->name('guru.store');

    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('guru.edit');

    Route::put('/guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');

    Route::get('/edit-password', [AdminAuthController::class, 'showEditPassword'])
        ->name('password.edit');

    Route::put('/edit-password', [AdminAuthController::class, 'updatePassword'])
        ->name('password.update');
});

