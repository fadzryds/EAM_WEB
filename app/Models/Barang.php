<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'merk',
        'umur_ekonomis_tahun',
        'spesifikasi',
        'gambar',
    ];

    protected $casts = [
        'umur_ekonomis_tahun' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            KategoriBarang::class,
            'kategori_id'
        );
    }

    public function stock(): HasOne
    {
        return $this->hasOne(
            StockAset::class,
            'barang_id'
        );
    }

    public function unitAset(): HasMany
    {
        return $this->hasMany(
            UnitAset::class,
            'barang_id'
        );
    }

    public function asetMasuk(): HasMany
    {
        return $this->hasMany(
            AsetMasuk::class,
            'barang_id'
        );
    }

    public function asetKeluar(): HasMany
    {
        return $this->hasMany(
            AsetKeluar::class,
            'barang_id'
        );
    }
}
