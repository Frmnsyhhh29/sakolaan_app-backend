<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;

// ============================================
// PUBLIC ROUTES (Tidak perlu token)
// ============================================

// Test endpoint
Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API berjalan'
    ]);
});

Route::get('/kelas', [KelasController::class, 'index']);
Route::post('/kelas', [KelasController::class, 'store']);
Route::get('/kelas/{id}', [KelasController::class, 'show']);

Route::get('/mapel', [MapelController::class, 'index']);
Route::post('/mapel', [MapelController::class, 'store']);
Route::get('/mapel/{id}', [MapelController::class, 'show']);
Route::put('/mapel/{id}', [MapelController::class, 'update']);
Route::delete('/mapel/{id}', [MapelController::class, 'destroy']);


Route::get('/nilai', [NilaiController::class, 'index']);
Route::post('/nilai', [NilaiController::class, 'store']);
Route::get('/nilai/{id}', [NilaiController::class, 'show']);
Route::put('/nilai/{id}', [NilaiController::class, 'update']);
Route::delete('/nilai/{id}', [NilaiController::class, 'destroy']);

// Auth routes - tidak perlu login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ============================================
// PROTECTED ROUTES (Perlu token untuk akses)
// ============================================

Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Siswa CRUD - hanya bisa diakses kalau sudah login
    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::post('/siswa', [SiswaController::class, 'store']);
    Route::get('/siswa/{id}', [SiswaController::class, 'show']);
    Route::put('/siswa/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);
});