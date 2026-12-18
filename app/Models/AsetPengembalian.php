<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsetPengembalian extends Model
{
    protected $table = 'aset_pengembalian';

    protected $fillable = [
        'stock_id',
        'peminjaman_detail_id',
        'instalasi_detail_id',
        'kode_pengembalian',
        'jumlah',
        'kondisi_pengembalian',
        'keterangan',
        'tanggal_pengembalian',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal_pengembalian' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockAset::class, 'stock_id');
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
