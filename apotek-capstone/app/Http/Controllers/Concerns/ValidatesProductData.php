<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

trait ValidatesProductData
{
    protected function validatedProductData(Request $request, ?Obat $obat = null): array
    {
        $jenisProduk = $request->input('jenis_produk', $obat?->jenis_produk ?? 'obat');
        $jenisKategori = $jenisProduk === 'obat' ? 'obat' : 'non_obat';
        $kategoriWajib = $jenisProduk !== 'obat'
            || ($request->exists('jenis_produk') && $obat === null)
            || ($obat && $request->exists('jenis_produk') && $jenisKategori !== ($obat->jenis_produk === 'obat' ? 'obat' : 'non_obat'));

        $uniqueKode = Rule::unique('obat', 'kode_obat');
        $uniqueBarcode = Rule::unique('obat', 'barcode');

        if ($obat) {
            $uniqueKode->ignore($obat->getKey());
            $uniqueBarcode->ignore($obat->getKey());
        }

        $data = $request->validate([
            'kode_obat' => ['required', 'string', 'max:20', $uniqueKode],
            'nama_obat' => ['required', 'string', 'max:255'],
            'jenis_produk' => ['sometimes', 'required', Rule::in(Obat::JENIS_PRODUK)],
            'barcode' => ['nullable', 'string', 'max:100', $uniqueBarcode],
            'merek' => ['nullable', 'string', 'max:100'],
            'status_aktif' => ['sometimes', 'required', 'boolean'],
            'kategori_id' => [
                $kategoriWajib ? 'required' : 'nullable',
                'integer',
                Rule::exists('kategori', 'id_kategori')->where('jenis_kategori', $jenisKategori),
            ],
            'satuan' => ['required', 'string', 'max:20'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if (
            $obat
            && isset($data['jenis_produk'])
            && $data['jenis_produk'] !== $obat->jenis_produk
            && ! array_key_exists('kategori_id', $data)
            && $obat->kategori_id !== null
        ) {
            $obat->loadMissing('kategoriRelasi');

            if ($obat->kategoriRelasi?->jenis_kategori !== $jenisKategori) {
                throw ValidationException::withMessages([
                    'kategori_id' => ['Pilih kategori yang sesuai dengan jenis produk.'],
                ]);
            }
        }

        if (! $obat) {
            $data['jenis_produk'] ??= 'obat';
            $data['status_aktif'] ??= true;
        }

        $data['apotek'] = $request->user()->apotek;

        return $data;
    }
}
