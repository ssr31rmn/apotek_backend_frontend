<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Obat Bebas' => 'obat',
            'Obat Bebas Terbatas' => 'obat',
            'Obat Keras' => 'obat',
            'Vitamin' => 'obat',
            Kategori::NAMA_NON_OBAT => 'non_obat',
        ];

        foreach ($kategori as $namaKategori => $jenisKategori) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $namaKategori],
                ['jenis_kategori' => $jenisKategori],
            );
        }
    }
}
