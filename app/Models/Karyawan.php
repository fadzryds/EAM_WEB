<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'No_Karyawan',
        'alamat',
        'agama',
        'status_id',
        'department_id',
        'no_telepon',
        'jabatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // Instalasi yang dikerjakan atau ditangani karyawan.
    public function instalasi(): HasMany
    {
        return $this->hasMany(Instalasi::class, 'karyawan_id');
    }

    // Maintenance yang diajukan karyawan.
    public function maintenanceDiajukan(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'karyawan_id');
    }

    // Maintenance yang ditangani sebagai teknisi.
    public function maintenanceDitangani(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'teknisi_id');
    }
}