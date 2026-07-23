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
        Schema::table('peminjamans', function (Blueprint $table) {

            $table->string('foto_proses')->nullable();

            $table->string('foto_dipinjam')->nullable();

            $table->string('foto_pengecekan')->nullable();

            $table->string('foto_pengembalian')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {

            $table->dropColumn([
                'foto_proses',
                'foto_dipinjam',
                'foto_pengecekan',
                'foto_pengembalian'
            ]);

        });
    }
};