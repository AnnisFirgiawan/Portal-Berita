<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BeritaController;

// API Routes dengan Bearer Token Authentication
Route::middleware('auth:sanctum')->group(function () {
    
    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Berita API Endpoints
    Route::prefix('beritas')->group(function () {
        // Fetch berita berdasarkan kategori (paginated)
        Route::get('/kategori/{kategori}', [BeritaController::class, 'byKategori']);
        
        // Fetch berita berdasarkan pencarian judul (paginated)
        Route::get('/search', [BeritaController::class, 'searchByJudul']);
        
        // Fetch berita berdasarkan ID (single)
        Route::get('/{id}', [BeritaController::class, 'show']);
    });
});