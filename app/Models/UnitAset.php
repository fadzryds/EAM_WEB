<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitAset extends Model
{
    protected $table = 'unit_aset';

    protected $fillable = [
        'barang_id',
        'no_assets',
        'serial_number',
        'department_id',
        'status_id',
        'lokasi_jenis',
        'customer',
        'alamat_lokasi',
        'qr_code',
        'tanggal_perolehan',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function instalasiDetails(): HasMany
    {
        return $this->hasMany(InstalasiDetail::class, 'unit_aset_id');
    }

    public function maintenanceDetails(): HasMany
    {
        return $this->hasMany(MaintenanceDetail::class, 'unit_aset_id');
    }
}
