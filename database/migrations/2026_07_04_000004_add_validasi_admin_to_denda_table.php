<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denda', function (Blueprint $table) {

            // harga denda asli yang diinput mekanik (disimpan agar tidak hilang
            // saat admin mengubah harga, untuk keperluan audit / anti kecurangan)
            $table->bigInteger('nominal_mekanik')->nullable()->after('nominal');

            // apakah harga denda sudah divalidasi (disetujui / diubah) oleh admin
            $table->boolean('divalidasi_admin')->default(false)->after('status_validasi');

            $table->foreignId('divalidasi_oleh')
                ->nullable()
                ->after('divalidasi_admin')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('divalidasi_at')->nullable()->after('divalidasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->dropConstrainedForeignId('divalidasi_oleh');
            $table->dropColumn(['nominal_mekanik', 'divalidasi_admin', 'divalidasi_at']);
        });
    }
};
