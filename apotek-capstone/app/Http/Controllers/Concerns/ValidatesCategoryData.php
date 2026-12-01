<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidationValidator;

trait ValidatesCategoryData
{
    protected function categoryValidator(Request $request, ?Kategori $kategori = null): ValidationValidator
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori?->id_kategori, 'id_kategori'),
            ],
            'jenis_kategori' => ['sometimes', 'required', Rule::in(['obat', 'non_obat'])],
        ]);

        $validator->after(function (ValidationValidator $validator) use ($request, $kategori) {
            $namaKategori = $request->input('nama_kategori');
            $namaKategori = is_string($namaKategori) ? trim($namaKategori) : '';
            $jenisKategori = $request->input('jenis_kategori', $kategori?->jenis_kategori ?? 'obat');

            if (! is_string($jenisKategori) || ! in_array($jenisKategori, ['obat', 'non_obat'], true)) {
                return;
            }

            if ($jenisKategori === 'non_obat' && $namaKategori !== Kategori::NAMA_NON_OBAT) {
                $validator->errors()->add('nama_kategori', 'Kategori kelompok non-obat harus bernama Non-Obat.');
            }

            if ($jenisKategori === 'obat' && strtolower($namaKategori) === strtolower(Kategori::NAMA_NON_OBAT)) {
                $validator->errors()->add('nama_kategori', 'Nama Non-Obat hanya dapat digunakan untuk kelompok non-obat.');
            }

            if ($jenisKategori === 'non_obat') {
                $genericCategoryExists = Kategori::query()
                    ->where('jenis_kategori', 'non_obat')
                    ->when($kategori, fn ($query) => $query->where('id_kategori', '!=', $kategori->id_kategori))
                    ->exists();

                if ($genericCategoryExists) {
                    $validator->errors()->add('jenis_kategori', 'Kategori generik Non-Obat sudah tersedia.');
                }
            }

            if ($kategori && $kategori->jenis_kategori !== $jenisKategori) {
                $incompatibleProducts = $kategori->obat()->withTrashed();

                if ($jenisKategori === 'obat') {
                    $incompatibleProducts->where('jenis_produk', '!=', 'obat');
                } else {
                    $incompatibleProducts->where('jenis_produk', 'obat');
                }

                if ($incompatibleProducts->exists()) {
                    $validator->errors()->add('jenis_kategori', 'Kelompok kategori tidak dapat diubah karena tidak sesuai dengan jenis produk yang menggunakannya.');
                }
            }
        });

        return $validator;
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedCategoryData(Request $request, ?Kategori $kategori = null): array
    {
        $validated = $this->categoryValidator($request, $kategori)->validate();
        $validated['jenis_kategori'] ??= $kategori?->jenis_kategori ?? 'obat';

        return $validated;
    }
}
