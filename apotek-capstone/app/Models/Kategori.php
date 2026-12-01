<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    public const NAMA_NON_OBAT = 'Non-Obat';

    public const JENIS_KATEGORI = ['obat', 'non_obat'];

    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = ['nama_kategori', 'jenis_kategori'];

    public function obat(): HasMany
    {
        return $this->hasMany(Obat::class, 'kategori_id', 'id_kategori');
    }
}
