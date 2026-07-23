<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dendas', function (Blueprint $table) {

            // hapus foreign key lama kalau ada
            $table->dropForeign(['peminjaman_id']);

            // hapus kolom lama
            $table->dropColumn('peminjaman_id');

            // tambah kolom baru
            $table->foreignId('pengajuan_id')
                ->after('id')
                ->constrained('peminjamans') // atau tabel pengajuan kalau ada
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('dendas', function (Blueprint $table) {

            $table->dropForeign(['pengajuan_id']);
            $table->dropColumn('pengajuan_id');

            $table->foreignId('peminjaman_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }
};