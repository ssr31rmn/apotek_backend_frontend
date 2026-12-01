<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $fillable = [
        'penjualan_id',
        'obat_id',
        'jumlah',
        'harga_jual',
        'subtotal',
        'nama_produk',
        'kode_produk',
        'satuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_jual' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class);
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class)->withTrashed();
    }

    public function namaProduk(): string
    {
        return $this->nama_produk ?: ($this->obat?->nama_obat ?? '-');
    }

    public function kodeProduk(): string
    {
        return $this->kode_produk ?: ($this->obat?->kode_obat ?? '-');
    }

    public function satuanProduk(): string
    {
        return $this->satuan ?: ($this->obat?->satuan ?? '');
    }
}
