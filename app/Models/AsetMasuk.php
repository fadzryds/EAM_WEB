<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsetMasuk extends Model
{
    protected $table = 'aset_masuk';

    protected $fillable = [
        'stock_id',
        'barang_id',
        'pengadaan_id',
        'kode_masuk',
        'jumlah',
        'tanggal_masuk',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal_masuk' => 'date',
    ];

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockAset::class, 'stock_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pengadaan(): BelongsTo
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }
}