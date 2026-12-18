<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InstalasiDetail extends Model
{
    protected $table = 'instalasi_detail';

    const UPDATED_AT = null;

    protected $fillable = [
        'instalasi_id',
        'unit_aset_id',
        'tindakan',
        'keterangan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function instalasi(): BelongsTo
    {
        return $this->belongsTo(Instalasi::class, 'instalasi_id');
    }

    public function unitAset(): BelongsTo
    {
        return $this->belongsTo(UnitAset::class, 'unit_aset_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(AsetPengembalian::class, 'instalasi_detail_id');
    }
}