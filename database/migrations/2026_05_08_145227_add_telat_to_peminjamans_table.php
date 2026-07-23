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

            // jumlah hari keterlambatan
            $table->integer('hari_telat')->default(0);

            // nominal denda keterlambatan
            $table->bigInteger('denda_telat')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {

            $table->dropColumn([
                'hari_telat',
                'denda_telat'
            ]);

        });
    }
};