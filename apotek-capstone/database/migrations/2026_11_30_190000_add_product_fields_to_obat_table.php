<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            $table->string('jenis_produk', 20)->default('obat');
            $table->string('barcode', 100)->nullable();
            $table->string('merek', 100)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->unique('barcode', 'obat_barcode_unique');
            $table->index(['apotek', 'jenis_produk', 'status_aktif'], 'obat_apotek_jenis_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            $table->dropUnique('obat_barcode_unique');
            $table->dropIndex('obat_apotek_jenis_status_index');
            $table->dropColumn(['jenis_produk', 'barcode', 'merek', 'status_aktif']);
        });
    }
};
