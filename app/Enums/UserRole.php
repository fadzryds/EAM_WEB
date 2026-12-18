<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN_GLOBAL = 'admin_global';
    case ADMIN_GUDANG = 'admin_gudang';
    case PURCHASING = 'purchasing';
    case FINANCE = 'finance';
    case IT_SUPPORT = 'it_support';
    case KARYAWAN = 'karyawan';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN_GLOBAL => 'Admin Global',
            self::ADMIN_GUDANG => 'Admin Gudang',
            self::PURCHASING => 'Purchasing',
            self::FINANCE => 'Finance',
            self::IT_SUPPORT => 'IT Support',
            self::KARYAWAN => 'Karyawan',
        };
    }
}
