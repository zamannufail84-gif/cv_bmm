<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rename tabel-tabel custom aplikasi dari bentuk jamak (ada huruf "s"
     * di belakang) menjadi bentuk singular, sesuai revisi sidang.
     *
     * Tabel bawaan Laravel (users, password_reset_tokens, failed_jobs,
     * personal_access_tokens, sessions) SENGAJA tidak diubah karena
     * diikat erat ke sistem auth/Sanctum Laravel.
     *
     * Menggunakan Schema::rename() (bukan drop+create) supaya data yang
     * sudah ada di database hosting TIDAK HILANG.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // Kasus khusus: ada 2 migration lama yang sempat membuat tabel
        // 'denda' (unused/legacy, dari percobaan awal) dan 'dendas' (yang
        // benar-benar dipakai aplikasi sekarang). Kalau tabel 'denda' lama
        // itu masih ada dan kosong, kita hapus dulu supaya tidak bentrok
        // nama saat 'dendas' di-rename jadi 'denda'.
        if (Schema::hasTable('denda') && Schema::hasTable('dendas')) {
            $sisaDataLama = DB::table('denda')->count();

            if ($sisaDataLama === 0) {
                Schema::drop('denda');
            } else {
                // Ada data di tabel 'denda' lama, jangan dihapus otomatis.
                // Ganti nama dulu jadi arsip supaya tidak tertimpa, lalu
                // silakan cek manual & pindahkan datanya jika diperlukan.
                Schema::rename('denda', 'denda_lama_arsip');
            }
        }

        $map = [
            'alats'       => 'alat',
            'peminjamans' => 'peminjaman',
            'dendas'      => 'denda',
            'pengajuans'  => 'pengajuan',
            'testimonis'  => 'testimoni',
            'layanans'    => 'layanan',
        ];

        foreach ($map as $lama => $baru) {
            if (Schema::hasTable($lama) && !Schema::hasTable($baru)) {
                Schema::rename($lama, $baru);
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        $map = [
            'alat'       => 'alats',
            'peminjaman' => 'peminjamans',
            'denda'      => 'dendas',
            'pengajuan'  => 'pengajuans',
            'testimoni'  => 'testimonis',
            'layanan'    => 'layanans',
        ];

        foreach ($map as $lama => $baru) {
            if (Schema::hasTable($lama) && !Schema::hasTable($baru)) {
                Schema::rename($lama, $baru);
            }
        }

        Schema::enableForeignKeyConstraints();
    }
};
