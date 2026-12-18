<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsetKeluar extends Model
{
    protected $table = 'aset_keluar';

    protected $fillable = [
        'stock_id',
        'barang_id',
        'peminjaman_detail_id',
        'instalasi_detail_id',
        'kode_keluar',
        'jumlah',
        'tanggal_keluar',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal_keluar' => 'date',
    ];

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockAset::class, 'stock_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function instalasiDetail(): BelongsTo
    {
        return $this->belongsTo(
            InstalasiDetail::class,
            'instalasi_detail_id'
        );
    }

    public function peminjamanDetail(): BelongsTo
    {
        return $this->belongsTo(
            PeminjamanDetail::class,
            'peminjaman_detail_id'
        );
    }
}
