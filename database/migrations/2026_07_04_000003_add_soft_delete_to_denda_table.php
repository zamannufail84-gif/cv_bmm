<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->softDeletes();

            // null / diajukan / ditolak
            $table->string('status_hapus')->nullable()->after('status_validasi');

            $table->foreignId('diajukan_hapus_oleh')
                ->nullable()
                ->after('status_hapus')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diajukan_hapus_oleh');
            $table->dropColumn(['status_hapus']);
            $table->dropSoftDeletes();
        });
    }
};
