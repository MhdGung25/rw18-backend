<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import Semua Controller
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\SuratController;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\KegiatanController;
use App\Http\Controllers\Api\NotulensiController;
use App\Http\Controllers\Api\DokumentasiController;
use App\Http\Controllers\Api\DashboardController; 

/*
|--------------------------------------------------------------------------
| API Routes - Sistem Digital Sekretariat RW 18
|--------------------------------------------------------------------------
*/

// --- 1. ROUTE PUBLIK (Bisa diakses siapa saja / Visitor) ---
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [DashboardController::class, 'index']); 

// Rute Dokumentasi & Kegiatan agar bisa dilihat di Galeri/Halaman Depan tanpa error 401
Route::get('/dokumentasi', [DokumentasiController::class, 'index']);
Route::get('/dokumentasi/{id}', [DokumentasiController::class, 'show']);
Route::get('/kegiatan', [KegiatanController::class, 'index']);

// Data organisasi yang boleh dilihat umum
Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/surat', [SuratController::class, 'index']);


// --- 2. ROUTE PRIVATE (Wajib Login & Membawa Token Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {

    // Auth & Profile
    Route::get('/user', function (Request $request) {
        return $request->user(); 
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Manajemen Anggota
    Route::post('/anggota', [AnggotaController::class, 'store']);
    Route::put('/anggota/{id}', [AnggotaController::class, 'update']);
    Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy']);

    // Manajemen Surat (Full CRUD)
    Route::apiResource('surat', SuratController::class)->except(['index']);
    Route::post('/surat/{id}', [SuratController::class, 'update']); // Untuk handling file via FormData

    // Manajemen Absensi
    Route::apiResource('absensi', AbsensiController::class);

    // Manajemen Kegiatan (Admin)
    Route::post('/kegiatan', [KegiatanController::class, 'store']);
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update']);
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
    
    // Manajemen Notulensi
    Route::apiResource('notulensi', NotulensiController::class);

    // Manajemen Dokumentasi (Admin Only)
    // Gunakan POST untuk update jika ada file (Spoofing)
    Route::post('/dokumentasi', [DokumentasiController::class, 'store']);
    Route::post('/dokumentasi/{id}', [DokumentasiController::class, 'update']); // Edit/Update
    Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy']);
});