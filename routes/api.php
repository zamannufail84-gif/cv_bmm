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

// Link sementara (signed URL, kedaluwarsa 15 menit) untuk membuka surat
// pengajuan lewat browser/aplikasi luar (misal file Word atau PDF yang
// tidak bisa ditampilkan sebagai gambar di dalam app). Sengaja di luar
// grup auth:sanctum -- karena browser eksternal tidak bisa mengirim
// header Authorization -- keamanannya digantikan oleh tanda tangan URL
// yang cuma bisa dibuat lewat endpoint /pengajuan/{id}/surat-link (yang
// tetap butuh login) dan otomatis kedaluwarsa.
Route::get('/pengajuan/{id}/surat-terbuka', [PengajuanController::class, 'suratTerbuka'])
    ->name('pengajuan.surat.terbuka')
    ->middleware('signed');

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
    Route::get('/pengajuan/{id}/surat', [PengajuanController::class, 'surat']);
    Route::get('/pengajuan/{id}/surat-link', [PengajuanController::class, 'suratLink']);

    // Verifikasi pengajuan -- khusus admin (dicek betulan lewat middleware
    // 'admin', BUKAN 'role:admin' yang di project ini masih belum aktif).
    Route::middleware('admin')->group(function () {
        Route::get('/admin/pengajuan', [PengajuanController::class, 'adminIndex']);
        Route::post('/admin/pengajuan/{id}/setujui', [PengajuanController::class, 'setujui']);
        Route::post('/admin/pengajuan/{id}/tolak', [PengajuanController::class, 'tolak']);

        // Peminjaman aktif & validasi pengajuan perpanjangan -- khusus admin.
        Route::get('/admin/peminjaman', [PeminjamanController::class, 'adminIndex']);
        Route::post('/admin/peminjaman/{id}/perpanjangan/setujui', [PeminjamanController::class, 'setujuiPerpanjangan']);
        Route::post('/admin/peminjaman/{id}/perpanjangan/tolak', [PeminjamanController::class, 'tolakPerpanjangan']);
    });

    // Peminjaman (setelah pengajuan disetujui admin)
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat']);
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show']);
    Route::post('/peminjaman/{id}/ajukan-kembali', [PeminjamanController::class, 'ajukanKembali']);
    Route::post('/peminjaman/{id}/perpanjangan', [PeminjamanController::class, 'ajukanPerpanjangan']);
});