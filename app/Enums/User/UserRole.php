<?php

namespace App\Enums\User;

enum UserRole: string
{
    case USER = 'User';
    case ADMIN = 'Admin';

    case IT_SUPPORT = 'IT Support';
    case ASSET_MANAGER = 'Asset Manager';
    case FINANCE = 'Finance';
    case PEMBINA = 'Pembina';
    case BLASTING = 'Blasting';
    case QC = 'QC';
    case SYSTEM_MANAGEMENT = 'Sistem Management';

    case ADMIN_KOPERASI = 'Admin Koperasi';
    case ADMIN_PELUNASAN = 'Admin Pelunasan';
    case PENGAWAS_KOPERASI = 'Pengawas Koperasi';
    case ANGGOTA_KOPERASI = 'Anggota Koperasi';

    public static function koperasiRoles(): array
    {
        return [
            self::ADMIN_KOPERASI->value,
            self::ADMIN_PELUNASAN->value,
            self::PENGAWAS_KOPERASI->value,
            self::ANGGOTA_KOPERASI->value,
        ];
    }
}
