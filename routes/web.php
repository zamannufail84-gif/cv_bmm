<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index']);


/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/
Route::get('/produk', [AlatController::class, 'produk'])
    ->name('produk');


/*
|--------------------------------------------------------------------------
| GAMBAR ALAT (PUBLIK)
|--------------------------------------------------------------------------
| Gambar alat disimpan sebagai BLOB di database, jadi butuh route
| khusus untuk stream gambarnya. Diletakkan di luar middleware admin
| supaya bisa tampil juga di halaman /produk yang bisa diakses tanpa login.
*/
Route::get('/alat/gambar/{id}', [AlatController::class, 'gambar'])
    ->name('gambar.alat');


/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/
Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('laporan.index');

Route::get('/laporan/export', [LaporanController::class, 'export'])
    ->middleware(['auth', 'role:admin'])
    ->name('laporan.export');

Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])
    ->middleware(['auth', 'role:admin'])
    ->name('laporan.export-pdf');

Route::get('/laporan/alat-rusak', [LaporanController::class, 'alatRusak'])
    ->middleware(['auth', 'role:admin'])
    ->name('laporan.alat-rusak');


/*
|--------------------------------------------------------------------------
| ALAT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/alat', [AlatController::class, 'index'])
        ->name('alat.index');

    Route::post('/alat', [AlatController::class, 'store'])
        ->name('alat.store');

    Route::put('/alat/{id}', [AlatController::class, 'update'])
        ->name('alat.update');

    Route::post('/alat/tambah-stok/{id}', [AlatController::class, 'tambahStok'])
        ->name('alat.tambah-stok');

    Route::get('/alat/delete/{id}', [AlatController::class, 'destroy'])
        ->name('kelola.alat.delete');

});


/*
|--------------------------------------------------------------------------
| GAMBAR BUKTI (SURAT PENGAJUAN, FOTO PEMINJAMAN, FOTO DENDA)
|--------------------------------------------------------------------------
| Dipakai bersama oleh halaman Admin dan Mekanik untuk menampilkan foto
| bukti, jadi middleware role TIDAK boleh admin-only. RoleMiddleware sudah
| mendukung multi-role dipisah koma: role:admin,mekanik
*/
Route::get('/peminjaman/gambar/{id}/{jenis}', [PengajuanController::class, 'gambarPeminjaman'])
    ->name('gambar.peminjaman');
Route::get('/denda/gambar/{id}', [AdminController::class, 'gambarDenda'])
    ->name('gambar.denda');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Kelola User
    |--------------------------------------------------------------------------
    | Ini dibuat supaya kalau sidebar kamu masih memakai /admin/user,
    | maka otomatis diarahkan ke /admin/users.
    */
    Route::get('/admin/user', function () {
        return redirect('/admin/users');
    })->name('admin.user');

    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::get('/admin/users/create', [AdminController::class, 'createUser'])
        ->name('admin.users.create');

    Route::post('/admin/users', [AdminController::class, 'storeUser'])
        ->name('admin.users.store');

    Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])
        ->name('admin.users.edit');

    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])
        ->name('admin.users.update');

    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');


    /*
    |--------------------------------------------------------------------------
    | Pengajuan dan Peminjaman
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/pengajuan', [PengajuanController::class, 'index'])
        ->name('admin.pengajuan');

    Route::get('/admin/peminjaman', [PengajuanController::class, 'index'])
        ->name('admin.peminjaman');

    Route::get('/admin/peminjaman-aktif', [AdminController::class, 'peminjamanAktif'])
        ->name('admin.peminjaman.aktif');

    Route::post('/admin/pengajuan/proses', [PengajuanController::class, 'storePeminjaman'])
        ->name('admin.pengajuan.proses');

    Route::post('/admin/konfirmasi/{id}', [PengajuanController::class, 'konfirmasiAdmin'])
        ->name('admin.konfirmasi');

    Route::post('/admin/perpanjangan/{id}/setuju', [PengajuanController::class, 'setujuiPerpanjangan'])
    	->name('admin.perpanjangan.setuju');

    Route::post('/admin/perpanjangan/{id}/tolak', [PengajuanController::class, 'tolakPerpanjangan'])
        ->name('admin.perpanjangan.tolak');


    /*
    |--------------------------------------------------------------------------
    | Alat Rusak
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/alat-rusak', [AdminController::class, 'alatRusak'])
        ->name('admin.alat-rusak');

    Route::post('/admin/alat-rusak/{id}/aksi', [AdminController::class, 'aksiAlatRusak'])
        ->name('admin.alat-rusak.aksi');
});


/*
|--------------------------------------------------------------------------
| PENGAJUAN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
        ->name('pengajuan.create');

    Route::post('/pengajuan', [PengajuanController::class, 'store'])
        ->name('pengajuan.store');

    Route::get('/pengajuan/tolak/{id}', [PengajuanController::class, 'tolak'])
        ->name('pengajuan.tolak');
    
    Route::get('/pengajuan/surat/{id}', [PengajuanController::class, 'lihatSurat'])
        ->name('gambar.pengajuan-surat');

});


/*
|--------------------------------------------------------------------------
| PEMINJAMAN USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::post('/peminjaman', [PengajuanController::class, 'storePeminjaman'])
        ->name('peminjaman.store');

    Route::post('/peminjaman/kembalikan/{id}', [PengajuanController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');

    Route::post('/peminjaman/ajukan-kembali/{id}', [PengajuanController::class, 'ajukanKembali'])
        ->name('user.ajukan.kembali');

    Route::post('/peminjaman/perpanjang/{id}', [PengajuanController::class, 'ajukanPerpanjangan'])
        ->name('peminjaman.perpanjang');

});


/*
|--------------------------------------------------------------------------
| MEKANIK
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mekanik'])->group(function () {

    Route::get('/mekanik', [MekanikController::class, 'index'])
        ->name('mekanik.dashboard');

    Route::get('/mekanik/peminjaman', [MekanikController::class, 'dataPeminjaman'])
        ->name('mekanik.peminjaman');

    Route::get('/mekanik/pengembalian', [MekanikController::class, 'pengembalian'])
        ->name('mekanik.pengembalian');

    Route::post('/mekanik/update/{id}', [MekanikController::class, 'updateStatus'])
        ->name('mekanik.update');

    Route::post('/mekanik/konfirmasi/{id}', [MekanikController::class, 'konfirmasi'])
        ->name('mekanik.konfirmasi');

    Route::put('/mekanik/konfirmasi-kembali/{id}', [MekanikController::class, 'konfirmasiKembali'])
        ->name('mekanik.konfirmasi.kembali');

    Route::get('/mekanik/riwayat', [MekanikController::class, 'riwayat'])
        ->name('mekanik.riwayat');

    Route::get('/mekanik/alat-rusak', [MekanikController::class, 'alatRusak'])
        ->name('mekanik.alat-rusak');

    Route::post('/mekanik/alat-rusak/{id}/update', [MekanikController::class, 'updateAlatRusak'])
        ->name('mekanik.alat-rusak.update');

});


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/user/profil', [UserController::class, 'profil'])
        ->name('user.profil');

    Route::post('/user/profil/update', [UserController::class, 'updateProfil'])
        ->name('user.profil.update');

    Route::get('/user/peminjaman', [PengajuanController::class, 'peminjamanUser'])
        ->name('user.peminjaman');

    Route::get('/user/pengajuan', [PengajuanController::class, 'userPengajuan'])
        ->name('user.pengajuan');

    Route::get('/user/riwayat-peminjaman', [PengajuanController::class, 'riwayat'])
        ->name('user.riwayat');

    Route::get('/user/profil/verifikasi-otp', [UserController::class, 'formOtp'])
        ->name('user.profil.otp');

    Route::post('/user/profil/verifikasi-otp', [UserController::class, 'verifikasiOtp'])
        ->name('user.profil.otp.verifikasi');

});


/*
|--------------------------------------------------------------------------
| USER TESTIMONI
|--------------------------------------------------------------------------
*/
Route::post('/testimoni', [TestimoniController::class, 'store'])
    ->middleware('auth')
    ->name('testimoni.store');


/*
|--------------------------------------------------------------------------
| DASHBOARD DEFAULT BREEZE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE BREEZE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| KODE OTP REGISTER
|--------------------------------------------------------------------------
*/
Route::get('/verifikasi/{id}', function ($id) {
    return view('auth.verifikasi', compact('id'));
})->name('verifikasi');

Route::post('/verifikasi/{id}', [RegisteredUserController::class, 'verifikasiOtp'])
    ->name('verifikasi.otp.register');

Route::post('/verifikasi/{id}/resend', [RegisteredUserController::class, 'resendOtp'])
    ->name('verifikasi.resend.register');


/*
|--------------------------------------------------------------------------
| KODE OTP LOGIN / NOMOR HP
|--------------------------------------------------------------------------
*/
Route::post('/kirim-otp-wa', [AuthenticatedSessionController::class, 'kirimOtpWa'])
    ->name('kirim.otp.wa');

Route::get('/verifikasi-otp/{id}', [AuthenticatedSessionController::class, 'formVerifikasiOtp'])
    ->name('form.verifikasi.otp');

Route::post('/verifikasi-otp/{id}', [AuthenticatedSessionController::class, 'verifikasiOtp'])
    ->name('verifikasi.otp');

Route::post('/kirim-ulang-otp/{id}', [AuthenticatedSessionController::class, 'resendOtp'])
    ->name('verifikasi.resend');

Route::get('/lengkapi-nomor-hp', [AuthenticatedSessionController::class, 'formNomorHp'])
    ->name('lengkapi.nomor.hp');

Route::post('/simpan-nomor-hp', [AuthenticatedSessionController::class, 'simpanNomorHp'])
    ->name('simpan.nomor.hp');


/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [AuthenticatedSessionController::class, 'redirectToGoogle'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [AuthenticatedSessionController::class, 'handleGoogleCallback'])
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';