<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Landing Page Routes (Public)
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/berita/{id}', [LandingController::class, 'show'])->name('landing.show');
Route::get('/hashtag/{hashtag}', [LandingController::class, 'searchByHashtag'])->name('landing.hashtag');

// Auth Routes
require __DIR__.'/auth.php';

// Dashboard Routes (Authenticated)
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    
    // Dashboard Home
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Berita Management
    Route::resource('beritas', BeritaController::class);
    Route::post('beritas/{berita}/validate', [BeritaController::class, 'validate'])->name('beritas.validate');
    Route::post('beritas/{id}/restore', [BeritaController::class, 'restore'])->name('beritas.restore');
    Route::get('beritas-export', [BeritaController::class, 'export'])->name('beritas.export');

    // User Management
    Route::resource('users', UserController::class);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::get('users-export', [UserController::class, 'export'])->name('users.export');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});