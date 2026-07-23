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
    Schema::table('pengajuans', function (Blueprint $table) {
        $table->date('tgl_pinjam')->nullable();
        $table->date('tgl_kembali')->nullable();
        $table->foreignId('alat_id')->nullable()->constrained();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            //
        });
    }
};
