<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockAset extends Model
{
    protected $table = 'stock_aset';

    protected $fillable = [
        'barang_id',
        'masuk_id',
        'keluar_id',
        'kode_stock',
        'total',
    ];

    protected $casts = [
        'total' => 'integer',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function transaksiMasuk(): HasMany
    {
        return $this->hasMany(AsetMasuk::class, 'stock_id');
    }

    public function transaksiKeluar(): HasMany
    {
        return $this->hasMany(AsetKeluar::class, 'stock_id');
    }

    public function pengembalian(): HasMany
    {
        return $this->hasMany(AsetPengembalian::class, 'stock_id');
    }
}
