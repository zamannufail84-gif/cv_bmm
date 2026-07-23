<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * PENTING: mengubah tipe kolom ke MEDIUMBLOB tidak menghapus data lama
     * (path file lama akan ikut tersimpan sebagai teks biasa di dalam blob).
     * Tapi supaya kolom benar-benar berisi data gambar asli (bukan cuma
     * path-nya), setelah migration ini jalan HARUS dilanjutkan dengan
     * menjalankan command `php artisan images:backfill-blob` di server
     * yang sama tempat folder storage/app/public aslinya berada.
     */
    public function up(): void
    {
        $kolomGambar = [
            'alat'       => ['gambar'],
            'denda'      => ['foto'],
            'peminjaman' => ['foto_proses', 'foto_dipinjam', 'foto_pengecekan', 'foto_pengembalian'],
            'pengajuan'  => ['surat'],
        ];

        foreach ($kolomGambar as $tabel => $kolomList) {
            foreach ($kolomList as $kolom) {
                if (Schema::hasColumn($tabel, $kolom)) {
                    DB::statement("ALTER TABLE `{$tabel}` MODIFY `{$kolom}` MEDIUMBLOB NULL");
                }

                $kolomMime = $kolom . '_mime';

                if (!Schema::hasColumn($tabel, $kolomMime)) {
                    Schema::table($tabel, function (Blueprint $table) use ($kolom, $kolomMime) {
                        $table->string($kolomMime, 60)->nullable()->after($kolom);
                    });
                }
            }
        }
    }

    public function down(): void
    {
        $kolomGambar = [
            'alat'       => ['gambar'],
            'denda'      => ['foto'],
            'peminjaman' => ['foto_proses', 'foto_dipinjam', 'foto_pengecekan', 'foto_pengembalian'],
            'pengajuan'  => ['surat'],
        ];

        foreach ($kolomGambar as $tabel => $kolomList) {
            foreach ($kolomList as $kolom) {
                if (Schema::hasColumn($tabel, $kolom)) {
                    DB::statement("ALTER TABLE `{$tabel}` MODIFY `{$kolom}` VARCHAR(255) NULL");
                }

                $kolomMime = $kolom . '_mime';

                if (Schema::hasColumn($tabel, $kolomMime)) {
                    Schema::table($tabel, function (Blueprint $table) use ($kolomMime) {
                        $table->dropColumn($kolomMime);
                    });
                }
            }
        }
    }
};
