<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->string('nama_produk')->nullable();
            $table->string('kode_produk', 20)->nullable();
            $table->string('satuan', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->dropColumn(['nama_produk', 'kode_produk', 'satuan']);
        });
    }
};
