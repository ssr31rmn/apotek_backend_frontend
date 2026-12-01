<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Arahkan ke dashboard sesuai role user yang login.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->dashboardRoute());
    }

    public function admin(Request $request): View
    {
        $obat = Obat::query()->forUser($request->user());
        $pembelian = Pembelian::query()->whereHas(
            'user',
            fn (Builder $query) => $query->where('apotek', $request->user()->apotek),
        );
        $produkHampirKadaluarsa = $this->produkHampirKadaluarsa(clone $obat);

        return view('admin.dashboard', [
            'totalObat' => (clone $obat)->count(),
            'stokMenipis' => (clone $obat)->stokMenipis()->count(),
            'produkPerJenis' => $this->jumlahPerJenisProduk(clone $obat),
            'stokMinimumPerJenis' => $this->jumlahPerJenisProduk((clone $obat)->stokMenipis()),
            'jumlahProdukHampirKadaluarsa' => (clone $produkHampirKadaluarsa)->count(),
            'produkHampirKadaluarsa' => (clone $produkHampirKadaluarsa)->take(5)->get(),
            'totalSupplier' => Supplier::count(),
            'totalPembelianBulanIni' => (clone $pembelian)->whereBetween('tanggal_pembelian', [now()->startOfMonth(), now()->endOfMonth()])->sum('total'),
            'pembelianTerbaru' => (clone $pembelian)->with('supplier')->latest('tanggal_pembelian')->take(5)->get(),
        ]);
    }

    public function kasir(Request $request): View
    {
        $obat = Obat::query()->forUser($request->user());
        $penjualan = Penjualan::query()->forUser($request->user());
        $produkHampirKadaluarsa = $this->produkHampirKadaluarsa(clone $obat);

        return view('kasir.dashboard', [
            'totalObat' => (clone $obat)->count(),
            'obatMenipis' => (clone $obat)->stokMenipis()->orderBy('stok')->get(),
            'produkPerJenis' => $this->jumlahPerJenisProduk(clone $obat),
            'stokMinimumPerJenis' => $this->jumlahPerJenisProduk((clone $obat)->stokMenipis()),
            'jumlahProdukHampirKadaluarsa' => (clone $produkHampirKadaluarsa)->count(),
            'produkHampirKadaluarsa' => (clone $produkHampirKadaluarsa)->take(5)->get(),
            'riwayatTerakhir' => $penjualan->with('detail.obat')->latest('tanggal_penjualan')->take(3)->get(),
        ]);
    }

    // Halaman transaksi kini ditangani KasirTransaksiController,
    // dan riwayat penjualan oleh PenjualanController.

    public function monitoring(Request $request): View
    {
        $obat = Obat::query()->forUser($request->user());

        return view('kasir.monitoring.index', [
            'totalObat' => (clone $obat)->count(),
            'obatMenipis' => (clone $obat)->stokMenipis()->orderBy('stok')->get(),
            'produkPerJenis' => $this->jumlahPerJenisProduk(clone $obat),
            'stokMinimumPerJenis' => $this->jumlahPerJenisProduk((clone $obat)->stokMenipis()),
            'obatHampirKadaluarsa' => $this->produkHampirKadaluarsa(clone $obat)->get(),
        ]);
    }

    /**
     * @param  Builder<Obat>  $obat
     */
    private function produkHampirKadaluarsa(Builder $obat): Builder
    {
        return $obat->whereNotNull('tanggal_kadaluarsa')
            ->whereDate('tanggal_kadaluarsa', '<=', now()->addMonths(3))
            ->orderBy('tanggal_kadaluarsa');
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
