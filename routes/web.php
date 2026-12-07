<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ConferenceController as AdminConferenceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'role:client,employee,admin'])->group(function () {
    Route::get('/conferences', [ConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])->name('conferences.show');
    Route::post('/conferences/{conference}/register', [ConferenceController::class, 'register'])
        ->middleware('role:client')->name('conferences.register');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update']);
    Route::resource('conferences', AdminConferenceController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
});
