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
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();

        // TANPA FOREIGN KEY DULU
        $table->unsignedBigInteger('pengajuan_id');
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('alat_id');

        $table->date('tgl_pinjam');
        $table->date('tgl_kembali');
        $table->string('status')->default('diproses');

        $table->timestamps();
    });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
