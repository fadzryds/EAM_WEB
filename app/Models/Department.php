<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $table = 'department';

    protected $fillable = [
        'kode_department',
        'name',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function karyawan(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'department_id');
    }

    public function unitAset(): HasMany
    {
        return $this->hasMany(UnitAset::class, 'department_id');
    }

    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'department_id');
    }
}