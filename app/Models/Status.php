<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = [
        'nama_status',
        'jenis_status',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function unitAset(): HasMany
    {
        return $this->hasMany(UnitAset::class, 'status_id');
    }

    public function instalasi(): HasMany
    {
        return $this->hasMany(Instalasi::class, 'status_id');
    }

    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'status_id');
    }
}
