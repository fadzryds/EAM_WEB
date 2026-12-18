<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instalasi extends Model
{
    protected $table = 'instalasi';

    const UPDATED_AT = null;

    protected $fillable = [
        'nomor_tiket',
        'customer',
        'alamat',
        'karyawan_id',
        'tanggal_instalasi',
        'jenis_pekerjaan',
        'keluhan',
        'catatan',
        'status_id',
    ];

    protected $casts = [
        'tanggal_instalasi' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(InstalasiDetail::class, 'instalasi_id');
    }
}