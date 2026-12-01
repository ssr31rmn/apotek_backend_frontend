<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Obat extends Model
{
    use HasFactory, SoftDeletes;

    public const JENIS_PRODUK = ['obat', 'makanan', 'minuman', 'non_obat'];

    protected $table = 'obat';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'jenis_produk',
        'barcode',
        'merek',
        'status_aktif',
        'apotek',
        'kategori_id',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'tanggal_kadaluarsa',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'status_aktif' => 'boolean',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class);
    }

    public function kategoriRelasi(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
    }

    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function scopeJenisProduk(Builder $query, ?string $jenisProduk): Builder
    {
        return $query->when($jenisProduk !== null && $jenisProduk !== '', fn (Builder $query) => $query->where('jenis_produk', $jenisProduk));
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        $search = trim($search);

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query->where('kode_obat', 'like', "%{$search}%")
                ->orWhere('nama_obat', 'like', "%{$search}%")
                ->orWhere('barcode', 'like', "%{$search}%")
                ->orWhere('merek', 'like', "%{$search}%")
                ->orWhereHas('kategoriRelasi', fn (Builder $query) => $query->where('nama_kategori', 'like', "%{$search}%"));
        });
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where($query->getModel()->getTable().'.apotek', $user->apotek);
    }
}
