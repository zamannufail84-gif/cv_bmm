<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->decimal('ppn', 12, 2)->default(0)->after('harga');
            $table->decimal('total_pembayaran', 12, 2)->default(0)->after('ppn');
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['ppn', 'total_pembayaran']);
        });
    }
};