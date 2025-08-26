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
        Schema::table('orders', function (Blueprint $table) {
            // Mengubah tipe kolom status menjadi string dan mengubah nilai defaultnya
            // Ini akan mengizinkan semua status baru yang Anda inginkan
            $table->string('status')->default('menunggu_konfirmasi')->change();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Untuk mengembalikan (opsional, bisa dikosongkan jika tidak perlu rollback)
            $table->string('status')->change();
        });
    }
};
