<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $existingNonObat = DB::table('kategori')
            ->where('nama_kategori', 'Non-Obat')
            ->first();

        if ($existingNonObat && DB::table('obat')->where('kategori_id', $existingNonObat->id_kategori)->exists()) {
            throw new RuntimeException(
                'Migration produk dihentikan: kategori "Non-Obat" sudah digunakan. Pindahkan produk terkait ke kategori obat terlebih dahulu.'
            );
        }

        Schema::table('kategori', function (Blueprint $table) {
            $table->string('jenis_kategori', 20)->default('obat');
            $table->index('jenis_kategori', 'kategori_jenis_kategori_index');
        });

        DB::table('kategori')->update(['jenis_kategori' => 'obat']);

        if ($existingNonObat) {
            DB::table('kategori')
                ->where('id_kategori', $existingNonObat->id_kategori)
                ->update([
                    'jenis_kategori' => 'non_obat',
                    'updated_at' => now(),
                ]);

            return;
        }

        DB::table('kategori')->insert([
            'nama_kategori' => 'Non-Obat',
            'jenis_kategori' => 'non_obat',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            $table->dropIndex('kategori_jenis_kategori_index');
            $table->dropColumn('jenis_kategori');
        });
    }
};
