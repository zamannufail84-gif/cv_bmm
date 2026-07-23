<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menyesuaikan panjang varchar(255) yang sebenarnya tidak perlu
     * sepanjang itu, berdasarkan data aktual yang sudah ada:
     * - nama_alat   : nama produk, cukup 150 karakter
     * - kondisi     : nilai tetap ('rusak_ringan'/'rusak_berat'), cukup 20
     * - status_validasi / status_hapus / status_perpanjangan: nilai tetap pendek, cukup 20
     * - status peminjaman : nilai terpanjang "menunggu_konfirmasi_mekanik" (28 char), cukup 40
     * - role / no_hp / otp_code : nilai pendek, cukup 20/20/10
     *
     * Kolom inti Laravel di tabel users (name, email, password) SENGAJA
     * tidak diubah karena 255 adalah standar aman untuk hash password &
     * email panjang, mengubahnya berisiko tanpa manfaat berarti.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `alat` MODIFY `nama_alat` VARCHAR(150) NOT NULL");

        DB::statement("ALTER TABLE `denda` MODIFY `kondisi` VARCHAR(20) NOT NULL");
        DB::statement("ALTER TABLE `denda` MODIFY `status_validasi` VARCHAR(20) NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `denda` MODIFY `status_hapus` VARCHAR(20) NULL");

        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` VARCHAR(40) NOT NULL DEFAULT 'diproses'");
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status_perpanjangan` VARCHAR(20) NULL");

        DB::statement("ALTER TABLE `pengajuan` MODIFY `status` VARCHAR(20) NULL DEFAULT 'menunggu'");

        DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(20) NOT NULL DEFAULT 'peminjam'");
        DB::statement("ALTER TABLE `users` MODIFY `no_hp` VARCHAR(20) NULL");
        DB::statement("ALTER TABLE `users` MODIFY `otp_code` VARCHAR(10) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `alat` MODIFY `nama_alat` VARCHAR(255) NOT NULL");

        DB::statement("ALTER TABLE `denda` MODIFY `kondisi` VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE `denda` MODIFY `status_validasi` VARCHAR(255) NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `denda` MODIFY `status_hapus` VARCHAR(255) NULL");

        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` VARCHAR(255) NOT NULL DEFAULT 'diproses'");
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status_perpanjangan` VARCHAR(255) NULL");

        DB::statement("ALTER TABLE `pengajuan` MODIFY `status` VARCHAR(50) NULL DEFAULT 'menunggu'");

        DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(255) NOT NULL DEFAULT 'peminjam'");
        DB::statement("ALTER TABLE `users` MODIFY `no_hp` VARCHAR(255) NULL");
        DB::statement("ALTER TABLE `users` MODIFY `otp_code` VARCHAR(255) NULL");
    }
};
