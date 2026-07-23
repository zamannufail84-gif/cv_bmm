<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Tanggal baru yang diajukan user saat minta perpanjangan
            $table->date('tgl_kembali_baru')->nullable()->after('tgl_kembali');

            // none/diajukan/disetujui/ditolak
            $table->string('status_perpanjangan')->nullable()->after('status');

            $table->text('alasan_perpanjangan')->nullable()->after('status_perpanjangan');

            // Hitung berapa kali sudah diperpanjang (opsional, untuk laporan)
            $table->unsignedTinyInteger('jumlah_perpanjangan')->default(0)->after('alasan_perpanjangan');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_kembali_baru',
                'status_perpanjangan',
                'alasan_perpanjangan',
                'jumlah_perpanjangan',
            ]);
        });
    }
};
