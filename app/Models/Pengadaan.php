<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';

    protected $fillable = [
        'nomor_pengadaan',
        'karyawan_id',
        'vendor_id',
        'barang_id',
        'jumlah_barang',
        'stok_minimum',
        'department_id',
        'tanggal',
        'keterangan',
        'status_id',
    ];

    public const UPDATED_AT = null;

    protected $casts = [
        'jumlah_barang' => 'integer',
        'stok_minimum' => 'integer',
        'tanggal' => 'date',
    ];

    public function asetMasuk(): HasMany
    {
        return $this->hasMany(AsetMasuk::class, 'pengadaan_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
