<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesProductData;
use App\Models\Obat;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    use ValidatesProductData;

    public function index(Request $request): View
    {
        $user = $request->user();
        $sortableColumns = [
            'kode' => 'kode_obat',
            'nama' => 'nama_obat',
            'stok' => 'stok',
            'kategori' => 'kategori.nama_kategori',
            'satuan' => 'satuan',
            'harga_jual' => 'harga_jual',
            'barcode' => 'barcode',
            'merek' => 'merek',
            'jenis_produk' => 'jenis_produk',
        ];
        $sortOption = $request->string('sort_option')->toString();
        $sort = $request->string('sort_by')->toString() ?: $request->string('sort')->toString();
        $direction = $request->string('direction')->lower()->toString();

        if ($sortOption !== '') {
            [$sort, $direction] = array_pad(explode('|', $sortOption, 2), 2, 'asc');
        }

        $sort = array_key_exists($sort, $sortableColumns) ? $sort : 'kode';
        $direction = $direction === 'desc' ? 'desc' : 'asc';

        $obat = Obat::query()
            ->forUser($user)
            ->with('kategoriRelasi')
            ->when($request->filled('jenis_produk'), fn ($query) => $query->jenisProduk($request->string('jenis_produk')->toString()))
            ->when($request->has('status_aktif'), fn ($query) => $query->where('status_aktif', $request->boolean('status_aktif')))
            ->when($request->filled('kategori_id'), fn($query) => $query->where('obat.kategori_id', $request->integer('kategori_id')))
            ->when($request->filled('satuan'), fn($query) => $query->where('satuan', $request->string('satuan')->toString()))
            ->when($request->filled('search'), fn ($query) => $query->search($request->string('search')->toString()))
            ->when($sort === 'kategori', fn($query) => $query->leftJoin('kategori', 'obat.kategori_id', '=', 'kategori.id_kategori')->select('obat.*'))
            ->orderBy($sortableColumns[$sort], $direction)
            ->paginate(10)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();
        $satuan = Obat::query()->forUser($user)->whereNotNull('satuan')->distinct()->orderBy('satuan')->pluck('satuan');

        return view('admin.obat.index', compact('obat', 'sort', 'direction', 'kategori', 'satuan'));
    }

    public function create(): View
    {
        return view('admin.obat.create', ['kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Obat::create($this->validatedData($request));

        return to_route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $this->ensureSameApotek($obat);

        return view('admin.obat.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        $this->ensureSameApotek($obat);

        return view('admin.obat.edit', ['obat' => $obat, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $this->ensureSameApotek($obat);
        $obat->update($this->validatedData($request, $obat));

        return to_route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        $this->ensureSameApotek($obat);
        $obat->delete();

        return to_route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Obat $obat = null): array
    {
        return $this->validatedProductData($request, $obat);
    }

    private function ensureSameApotek(Obat $obat): void
    {
        $user = request()->user();

        abort_unless($obat->apotek === $user->apotek, 404);
    }
}
