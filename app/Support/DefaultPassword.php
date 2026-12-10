<?php

namespace App\Support;

/**
 * Password bawaan yang diketahui banyak orang (dari konfigurasi lama dan seeder).
 * Tidak boleh dipakai untuk login maupun dipilih sebagai password baru.
 */
class DefaultPassword
{
    public static function all(): array
    {
        return array_values(array_unique(array_filter([
            (string) config('auth.initial_user_password'),
            'Password-123!',
            'Password-123',
            'System-Management-123!',
        ])));
    }

    public static function is(string $password): bool
    {
        return in_array($password, self::all(), true);
    }

    /**
     * Login dengan password bawaan hanya bisa diizinkan di luar production,
     * untuk akun uji (mis. @ypik.local) yang tidak punya kotak email.
     */
    public static function blocksLogin(string $password): bool
    {
        if (config('auth.allow_default_password_login') && !app()->environment('production')) {
            return false;
        }

        return self::is($password);
    }
}
