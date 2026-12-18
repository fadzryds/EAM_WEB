<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceDetail extends Model
{
    protected $table = 'maintenance_detail';

    const UPDATED_AT = null;

    protected $fillable = [
        'maintenance_id',
        'unit_aset_id',
        'tindakan',
        'keterangan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function maintenance(): BelongsTo
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id');
    }

    public function unitAset(): BelongsTo
    {
        return $this->belongsTo(UnitAset::class, 'unit_aset_id');
    }
}