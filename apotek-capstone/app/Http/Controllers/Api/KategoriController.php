<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ValidatesCategoryData;
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    use ValidatesCategoryData;

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil diambil.',
            'data' => Kategori::withCount('obat')
                ->orderBy('nama_kategori')
                ->get()
                ->map(fn(Kategori $kategori) => $this->kategoriData($kategori)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = $this->categoryValidator($request);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $validated['jenis_kategori'] ??= 'obat';
        $kategori = Kategori::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $this->kategoriData($kategori->loadCount('obat')),
        ], 201);
    }

    public function update(Request $request, Kategori $kategori): JsonResponse
    {
        $validator = $this->categoryValidator($request, $kategori);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $validated['jenis_kategori'] ??= $kategori->jenis_kategori;
        $kategori->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $this->kategoriData($kategori->fresh()->loadCount('obat')),
        ]);
    }

    public function destroy(Kategori $kategori): JsonResponse
    {
        if ($kategori->obat()->withTrashed()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori yang masih digunakan produk tidak dapat dihapus.',
                'errors' => [],
            ], 409);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus.',
            'data' => null,
        ]);
    }

    /** @return array<string, mixed> */
    private function kategoriData(Kategori $kategori): array
    {
        $produkCount = $kategori->obat_count ?? $kategori->obat()->count();

        return [
            'id_kategori' => $kategori->id_kategori,
            'nama_kategori' => $kategori->nama_kategori,
            'jenis_kategori' => $kategori->jenis_kategori,
            'produk_count' => $produkCount,
            'obat_count' => $produkCount,
        ];
    }
}
