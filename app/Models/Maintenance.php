<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Maintenance extends Model
{
    protected $table = 'maintenance';

    const UPDATED_AT = null;

    protected $fillable = [
        'nomor_tiket',
        'department_id',
        'karyawan_id',
        'teknisi_id',
        'tanggal_pengajuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis_maintenance',
        'keluhan',
        'catatan',
        'status_id',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'teknisi_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(MaintenanceDetail::class, 'maintenance_id');
    }
}