<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti nama kolom primary key dari `id` menjadi `id_<namatabel>` supaya
     * lebih deskriptif, sesuai revisi dosen penguji (termasuk tabel users).
     *
     * Tabel bawaan Laravel murni infrastruktur (password_reset_tokens,
     * failed_jobs, personal_access_tokens, migrations) SENGAJA tidak
     * diubah karena bukan bagian dari ERD aplikasi dan berisiko merusak
     * mekanisme internal Laravel (tracking migration, token Sanctum, dll)
     * tanpa manfaat akademis apa pun.
     *
     * users.id AMAN diganti karena:
     * - Laravel Auth & Sanctum mengambil primary key secara dinamis lewat
     *   getKeyName()/getKey(), bukan hardcode string 'id'.
     * - Semua relasi Eloquent di project ini ke User::class sudah memakai
     *   cara implisit/dinamis, kecuali 1 tempat yang sudah disesuaikan
     *   manual (Denda::mekanik()).
     *
     * MySQL otomatis menyesuaikan foreign key yang menunjuk ke kolom ini
     * (mengikuti internal index, bukan nama kolom), jadi relasi data
     * tetap aman. Foreign_key_checks tetap dimatikan sementara sebagai
     * langkah aman tambahan.
     */
    private array $map = [
        'alat'       => 'id_alat',
        'denda'      => 'id_denda',
        'peminjaman' => 'id_peminjaman',
        'pengajuan'  => 'id_pengajuan',
        'testimoni'  => 'id_testimoni',
        'users'      => 'id_users',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->map as $tabel => $kolomBaru) {
            if (Schema::hasColumn($tabel, 'id') && !Schema::hasColumn($tabel, $kolomBaru)) {
                DB::statement("ALTER TABLE `{$tabel}` CHANGE `id` `{$kolomBaru}` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->map as $tabel => $kolomBaru) {
            if (Schema::hasColumn($tabel, $kolomBaru) && !Schema::hasColumn($tabel, 'id')) {
                DB::statement("ALTER TABLE `{$tabel}` CHANGE `{$kolomBaru}` `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            }
        }

        Schema::enableForeignKeyConstraints();
    }
};
