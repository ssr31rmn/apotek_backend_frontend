@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')
@section('subheader', 'Ringkasan data apotek')

@section('content')
    @php
        $jenisProdukLabel = [
            'obat' => 'Obat',
            'makanan' => 'Makanan',
            'minuman' => 'Minuman',
            'non_obat' => 'Non-Obat',
        ];
        $stats = [
            ['label' => 'Total Produk', 'value' => number_format($totalObat)],
            ['label' => 'Produk Stok Minimum', 'value' => number_format($stokMenipis)],
            ['label' => 'Produk Kedaluwarsa ≤ 3 Bulan', 'value' => number_format($jumlahProdukHampirKadaluarsa)],
            ['label' => 'Supplier', 'value' => number_format($totalSupplier)],
            ['label' => 'Pembelian Bulan Ini', 'value' => 'Rp '.number_format($totalPembelianBulanIni, 0, ',', '.')],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Stok Minimum per Jenis Produk</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Produk yang stoknya mencapai atau di bawah batas minimum.</p>
                </div>
            </div>
            <ul class="divide-y divide-slate-100" role="list">
                @foreach ($jenisProdukLabel as $jenis => $label)
                    <li class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <p class="font-medium text-slate-900">{{ $label }}</p>
                            <p class="text-xs text-slate-500">{{ number_format($produkPerJenis[$jenis] ?? 0) }} produk terdaftar</p>
                        </div>
                        <span class="{{ ($stokMinimumPerJenis[$jenis] ?? 0) > 0 ? 'badge-warning' : 'badge-neutral' }}">
                            {{ number_format($stokMinimumPerJenis[$jenis] ?? 0) }} perlu diperiksa
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Produk Mendekati Kedaluwarsa</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Termasuk produk yang sudah melewati tanggal kedaluwarsa.</p>
                </div>
                <span class="badge-neutral">{{ number_format($jumlahProdukHampirKadaluarsa) }} produk</span>
            </div>
            <ul class="divide-y divide-slate-100" role="list">
                @forelse ($produkHampirKadaluarsa as $produk)
                    <li class="flex items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $produk->nama_obat }}</p>
                            <p class="text-xs text-slate-500">{{ $produk->kode_obat }} · {{ $jenisProdukLabel[$produk->jenis_produk] ?? 'Produk' }}</p>
                        </div>
                        <span class="{{ $produk->tanggal_kadaluarsa->isPast() ? 'badge-danger' : 'badge-warning' }} shrink-0">
                            {{ $produk->tanggal_kadaluarsa->translatedFormat('d M Y') }}
                        </span>
                    </li>
                @empty
                    <li class="empty-state"><p>Tidak ada produk yang mendekati kedaluwarsa.</p></li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Pembelian Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">No Faktur</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Supplier</th>
                        <th class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pembelianTerbaru as $pembelian)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $pembelian->no_faktur }}</td>
                            <td class="px-5 py-3">{{ $pembelian->tanggal_pembelian->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3">{{ $pembelian->supplier->nama_supplier }}</td>
                            <td class="px-5 py-3 text-right">Rp {{ number_format($pembelian->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada data pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
