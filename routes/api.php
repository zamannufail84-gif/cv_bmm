<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AlatController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\PengajuanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestimoniController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Route khusus untuk dikonsumsi app Flutter (JSON, auth pakai Sanctum
| Bearer token -- terpisah dari routes/web.php yang pakai session/Blade
| untuk web app. Keduanya jalan berdampingan, tidak saling mengganggu.
|
*/

// --- Publik (tidak perlu login) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Katalog alat bisa dilihat siapa saja tanpa login (landing page,
// katalog publik) -- sama seperti perilaku di website. Yang butuh
// login cuma proses pengajuan/peminjamannya, bukan lihat daftarnya.
Route::get('/alat', [AlatController::class, 'index']);
Route::get('/alat/{id}', [AlatController::class, 'show']);
Route::get('/alat/{id}/gambar', [AlatController::class, 'gambar']);

// publik — buat listing di app mobile (tanpa login)
Route::get('/testimoni', [TestimoniController::class, 'index']);

// butuh login — masukkan di dalam group auth:sanctum yang sudah ada
Route::middleware('auth:sanctum')->group(function () {
    // ...route yang sudah ada...
    Route::post('/testimoni', [TestimoniController::class, 'store']);
});

// --- Perlu login (kirim header: Authorization: Bearer <token>) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Pengajuan (permintaan awal peminjam, sebelum di-ACC admin)
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
    Route::get('/pengajuan', [PengajuanController::class, 'index']);
    Route::post('/pengajuan', [PengajuanController::class, 'store']);
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show']);

    // Peminjaman (setelah pengajuan disetujui admin)
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat']);
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show']);
    Route::post('/peminjaman/{id}/ajukan-kembali', [PeminjamanController::class, 'ajukanKembali']);
    Route::post('/peminjaman/{id}/perpanjangan', [PeminjamanController::class, 'ajukanPerpanjangan']);
});