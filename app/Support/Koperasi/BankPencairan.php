<?php

namespace App\Support\Koperasi;

class BankPencairan
{
    public const BANKS = [
        'Bank Central Asia (BCA)',
        'Bank Negara Indonesia (BNI)',
        'Bank Rakyat Indonesia (BRI)',
        'Bank Mandiri',
        'Bank Tabungan Negara (BTN)',
        'Bank Syariah Indonesia (BSI)',
        'CIMB Niaga',
        'Bank Danamon',
        'Bank Permata',
        'Bank OCBC',
        'Bank Mega',
        'Bank Panin',
        'Maybank Indonesia',
        'Bank Jago',
        'SeaBank Indonesia',
        'Bank Muamalat Indonesia',
        'Bank Sinarmas',
        'Bank BTPN / SMBC Indonesia',
        'Bank Neo Commerce',
        'Bank Raya Indonesia',
        'Bank Aladin Syariah',
        'Bank Victoria',
        'Bank Woori Saudara',
    ];

    private const ALIASES = [
        'BCA' => 'Bank Central Asia (BCA)',
        'BNI' => 'Bank Negara Indonesia (BNI)',
        'BRI' => 'Bank Rakyat Indonesia (BRI)',
        'BTN' => 'Bank Tabungan Negara (BTN)',
        'BSI' => 'Bank Syariah Indonesia (BSI)',
        'CIMB' => 'CIMB Niaga',
        'OCBC' => 'Bank OCBC',
        'SEABANK' => 'SeaBank Indonesia',
        'BTPN' => 'Bank BTPN / SMBC Indonesia',
        'SMBC' => 'Bank BTPN / SMBC Indonesia',
    ];

    public static function options(): array
    {
        return self::BANKS;
    }

    public static function normalize(?string $bank): ?string
    {
        $value = trim((string) $bank);
        if ($value === '') {
            return null;
        }

        foreach (self::ALIASES as $alias => $official) {
            if (strcasecmp($value, $alias) === 0) {
                return $official;
            }
        }

        return in_array($value, self::BANKS, true) ? $value : null;
    }

    public static function isValidBank(?string $bank): bool
    {
        return self::normalize($bank) !== null;
    }

    public static function isValidAccount(?string $account): bool
    {
        $digits = preg_replace('/\D+/', '', (string) $account) ?? '';
        return strlen($digits) >= 8 && strlen($digits) <= 20;
    }

    public static function validationError(
        ?string $bank,
        ?string $account,
        ?string $profilBank = null,
        ?string $profilRekening = null
    ): ?string {
        $normalBank = self::normalize($bank);
        if ($normalBank === null) {
            return 'Nama bank harus dipilih dari daftar bank yang tersedia.';
        }

        if (!self::isValidAccount($account)) {
            return 'Nomor rekening bank harus berisi 8 sampai 20 digit angka.';
        }

        if ($profilBank && $profilRekening) {
            $normalProfileBank = self::normalize($profilBank);
            $profileAccount = preg_replace('/\D+/', '', (string) $profilRekening) ?? '';
            $submittedAccount = preg_replace('/\D+/', '', (string) $account) ?? '';

            if (
                $normalProfileBank !== null
                && $profileAccount !== ''
                && ($normalBank !== $normalProfileBank || $submittedAccount !== $profileAccount)
            ) {
                return 'Rekening pencairan harus sama dengan bank dan nomor rekening yang tersimpan di profil Anda. Perbarui profil terlebih dahulu jika ingin mengganti rekening.';
            }
        }

        return null;
    }
}
