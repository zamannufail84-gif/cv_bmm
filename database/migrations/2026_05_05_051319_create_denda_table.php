<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->id();

            // RELASI
            $table->foreignId('peminjaman_id')
                  ->constrained('peminjamans')
                  ->cascadeOnDelete();

            $table->foreignId('mekanik_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // DATA DENDA
            $table->string('kondisi'); // baik, rusak_ringan, rusak_berat
            $table->text('deskripsi')->nullable();

            $table->bigInteger('nominal')->default(0); // lebih aman dari integer

            $table->string('bukti_foto')->nullable();

            // STATUS
            $table->enum('status_validasi', ['pending','disetujui','ditolak'])
                  ->default('pending');

            $table->enum('status_pembayaran', ['belum','lunas'])
                  ->default('belum');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};