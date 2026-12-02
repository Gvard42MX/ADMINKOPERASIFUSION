<?php

namespace App\Support\Koperasi;

class MetodePencairan
{
    public const BANK = 'Bank';
    public const GOPAY = 'GoPay';
    public const DANA = 'DANA';
    public const OVO = 'OVO';
    public const SHOPEEPAY = 'ShopeePay';
    public const LINKAJA = 'LinkAja';
    public const LAINNYA = 'Lainnya';

    public static function options(): array
    {
        return [
            self::BANK,
            self::GOPAY,
            self::DANA,
            self::OVO,
            self::SHOPEEPAY,
            self::LINKAJA,
            self::LAINNYA,
        ];
    }

    public static function validationRule(): array
    {
        return ['required', 'in:' . implode(',', self::options())];
    }

    public static function label(?string $metode, ?string $penyedia = null): string
    {
        if (!$metode) {
            return '-';
        }

        if ($metode === self::LAINNYA && $penyedia) {
            return $penyedia;
        }

        return $metode;
    }

    public static function accountLabel(?string $metode): string
    {
        return $metode === self::BANK
            ? 'Nomor Rekening Bank'
            : 'Nomor Akun / HP';
    }
}
