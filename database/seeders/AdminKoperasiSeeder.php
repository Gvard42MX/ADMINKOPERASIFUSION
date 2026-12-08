<?php

namespace Database\Seeders;

use App\Enums\User\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun Admin Koperasi awal (tanpa data demo).
 *
 * Jalankan: php artisan db:seed --class=AdminKoperasiSeeder
 *
 * - Hanya menambah 1 akun; tidak mengubah data lain.
 * - Jika email sudah ada, akun TIDAK diubah (password tidak ditimpa).
 * - Password awal dibaca dari .env (KOPERASI_ADMIN_INITIAL_PASSWORD), tidak ditulis di kode
 *   karena repository bersifat publik.
 * - Segera ganti password setelah login pertama, terutama sebelum dipakai di server produksi.
 */
class AdminKoperasiSeeder extends Seeder
{
    public const EMAIL = 'admin.koperasi@ypik.local';

    public function run(): void
    {
        $password = (string) env('KOPERASI_ADMIN_INITIAL_PASSWORD', '');
        if (strlen($password) < 12) {
            $this->command?->error('Isi KOPERASI_ADMIN_INITIAL_PASSWORD di .env (minimal 12 karakter) lalu jalankan ulang.');

            return;
        }

        $user = User::firstOrNew(['email' => self::EMAIL]);

        if ($user->exists) {
            $this->command?->warn('Akun ' . self::EMAIL . ' sudah ada; tidak diubah.');

            return;
        }

        $user->name = 'Admin Koperasi';
        $user->nama_lengkap = 'Admin Koperasi';
        $user->password = Hash::make($password);
        $user->role = UserRole::ADMIN_KOPERASI->value;
        $user->email_verified_at = now();
        $user->save();

        $this->command?->info('Akun Admin Koperasi dibuat: ' . self::EMAIL . ' (password awal: KOPERASI_ADMIN_INITIAL_PASSWORD di .env).');
    }
}
