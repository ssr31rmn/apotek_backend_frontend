<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Penjualan;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user?->can('dashboard.lihat'), 403);

        $obatQuery = Obat::query()->forUser($user);
        $hariIni = CarbonImmutable::today();

        $penjualanQuery = Penjualan::query()
            ->when($user->apotek, fn ($q) => $q->whereHas('user', fn ($uq) => $uq->where('apotek', $user->apotek)));

        $penjualanHariIniQuery = (clone $penjualanQuery)
            ->whereDate('tanggal_penjualan', $hariIni->toDateString());

        $totalObat = (clone $obatQuery)->count();
        $produkStokMinimum = (clone $obatQuery)->stokMenipis();
        $stokMenipisCount = (clone $produkStokMinimum)->count();
        $produkKedaluwarsa = (clone $obatQuery)
            ->whereNotNull('tanggal_kadaluarsa')
            ->whereDate('tanggal_kadaluarsa', '<=', now()->addMonths(3));
        $produkKedaluwarsaCount = (clone $produkKedaluwarsa)->count();
        $transaksiHariIni = (clone $penjualanHariIniQuery)->count();
        $penjualanHariIni = (float) (clone $penjualanHariIniQuery)->sum('total');

        $produkMenipis = (clone $produkStokMinimum)
            ->orderBy('stok')
            ->take(5)
            ->get()
            ->map(fn (Obat $item) => [
                'id' => $item->id,
                'kode_obat' => $item->kode_obat,
                'nama_obat' => $item->nama_obat,
                'kode_produk' => $item->kode_obat,
                'nama_produk' => $item->nama_obat,
                'jenis_produk' => $item->jenis_produk,
                'stok' => $item->stok,
                'stok_minimum' => $item->stok_minimum,
                'satuan' => $item->satuan,
                'status' => $item->stok < 1 ? 'habis' : 'menipis',
            ])->values();

        $produkHampirKedaluwarsa = (clone $produkKedaluwarsa)
            ->orderBy('tanggal_kadaluarsa')
            ->take(5)
            ->get()
            ->map(fn (Obat $item) => [
                'id' => $item->id,
                'kode_obat' => $item->kode_obat,
                'nama_obat' => $item->nama_obat,
                'kode_produk' => $item->kode_obat,
                'nama_produk' => $item->nama_obat,
                'jenis_produk' => $item->jenis_produk,
                'tanggal_kadaluarsa' => $item->tanggal_kadaluarsa?->toDateString(),
                'satuan' => $item->satuan,
                'stok' => $item->stok,
                'is_expired' => $item->tanggal_kadaluarsa?->isPast() ?? false,
            ])->values();

        // Transaksi terbaru
        $transaksiTerbaru = (clone $penjualanQuery)
            ->with(['user', 'detail.obat'])
            ->latest('tanggal_penjualan')
            ->take(5)
            ->get()
            ->map(fn (Penjualan $item) => [
                'id' => $item->id,
                'no_faktur' => $item->no_faktur,
                'kasir' => $item->user?->name ?? 'Kasir',
                'tanggal' => $item->tanggal_penjualan ? $item->tanggal_penjualan->format('d/m/Y H:i') : '-',
                'jumlah_item' => (int) $item->detail->sum('jumlah'),
                'total' => (float) $item->total,
            ])->values();

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil.',
            'data' => [
                'stats' => [
                    'total_produk' => $totalObat,
                    'total_obat' => $totalObat,
                    'stok_menipis' => $stokMenipisCount,
                    'produk_kedaluwarsa_3_bulan' => $produkKedaluwarsaCount,
                    'produk_per_jenis' => $this->jumlahPerJenisProduk(clone $obatQuery),
                    'stok_minimum_per_jenis' => $this->jumlahPerJenisProduk(clone $produkStokMinimum),
                    'transaksi_hari_ini' => $transaksiHariIni,
                    'penjualan_hari_ini' => $penjualanHariIni,
                ],
                'perlu_perhatian' => [
                    'produk_menipis' => $produkMenipis,
                    'obat_menipis' => $produkMenipis,
                    'produk_kedaluwarsa' => $produkHampirKedaluwarsa,
                    'obat_kedaluwarsa' => $produkHampirKedaluwarsa,
                ],
                'transaksi_terbaru' => $transaksiTerbaru,
            ],
        ]);
    }

    /**
     * @param  Builder<Obat>  $produk
     * @return array<string, int>
     */
    private function jumlahPerJenisProduk(Builder $produk): array
    {
        $jumlahPerJenis = $produk
            ->select('jenis_produk')
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('jenis_produk')
            ->pluck('jumlah', 'jenis_produk');

        return collect(Obat::JENIS_PRODUK)
            ->mapWithKeys(fn (string $jenis) => [$jenis => (int) $jumlahPerJenis->get($jenis, 0)])
            ->all();
    }
}
