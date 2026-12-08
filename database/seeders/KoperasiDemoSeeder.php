<?php

namespace Database\Seeders;

use App\Enums\User\UserRole;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengaturanBunga;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Data DEMO untuk mencoba modul Koperasi yang sudah digabung ke Sistem Operasional.
 *
 * Jalankan: php artisan db:seed --class=KoperasiDemoSeeder
 *
 * - Hanya MENAMBAH data; tidak mengubah atau menghapus data lain.
 * - Aman dijalankan berulang (akun dicari per email, data demo ditandai "[DEMO]").
 * - Ditolak di environment production.
 *
 * Semua akun demo memakai password dari .env (KOPERASI_DEMO_PASSWORD), tidak ditulis di kode
 * karena repository bersifat publik. Hapus akun demo sebelum sistem dipakai dengan data asli.
 */
class KoperasiDemoSeeder extends Seeder
{
    private const MARKER = '[DEMO]';

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('KoperasiDemoSeeder tidak boleh dijalankan di production.');
        }

        $password = (string) env('KOPERASI_DEMO_PASSWORD', '');
        if (strlen($password) < 12) {
            throw new RuntimeException('Isi KOPERASI_DEMO_PASSWORD di .env (minimal 12 karakter) lalu jalankan ulang.');
        }

        DB::transaction(function () use ($password): void {
            $users = $this->seedUsers($password);
            $anggota = $this->seedAnggota($users['anggota']);
            $this->seedSimpanan($anggota);
            $this->seedPinjaman($anggota);
            $this->seedKasUsaha();
        });

        $this->command?->info('Data demo Koperasi siap. Password semua akun demo: KOPERASI_DEMO_PASSWORD di .env.');
    }

    /**
     * @return array<string, User>
     */
    private function seedUsers(string $plainPassword): array
    {
        $accounts = [
            'admin' => ['admin.koperasi@ypik.local', 'Admin Koperasi Demo', UserRole::ADMIN_KOPERASI],
            'pelunasan' => ['admin.pelunasan@ypik.local', 'Admin Pelunasan Demo', UserRole::ADMIN_PELUNASAN],
            'pengawas' => ['pengawas.koperasi@ypik.local', 'Pengawas Koperasi Demo', UserRole::PENGAWAS_KOPERASI],
            'anggota' => ['anggota.koperasi@ypik.local', 'Anggota Koperasi Demo', UserRole::ANGGOTA_KOPERASI],
        ];

        $password = Hash::make($plainPassword);
        $result = [];

        foreach ($accounts as $key => [$email, $name, $role]) {
            $user = User::firstOrNew(['email' => $email]);

            if (!$user->exists) {
                $user->name = $name;
                $user->nama_lengkap = $name;
                $user->password = $password;
                $user->role = $role->value;
                $user->email_verified_at = now();
                $user->no_hp = '081200000000';
                $user->alamat = 'Alamat demo, tidak untuk data asli.';
                $user->save();
            }

            $result[$key] = $user;
        }

        return $result;
    }

    /**
     * @return array<int, AnggotaKoperasi>
     */
    private function seedAnggota(User $anggotaUser): array
    {
        $rows = [
            ['AGT-DEMO-001', 'Anggota Koperasi Demo', $anggotaUser->id],
            ['AGT-DEMO-002', 'Budi Demo', null],
            ['AGT-DEMO-003', 'Siti Demo', null],
        ];

        $result = [];

        foreach ($rows as $i => [$idAnggota, $nama, $userId]) {
            $result[] = AnggotaKoperasi::firstOrCreate(
                ['id_anggota' => $idAnggota],
                [
                    'user_id' => $userId,
                    'nama' => $nama,
                    'nik' => sprintf('00000000000000%02d', $i + 1), // NIK dummy
                    'no_hp' => '08120000000' . ($i + 1),
                    'tanggal_join' => now()->subMonths(6)->toDateString(),
                ]
            );
        }

        return $result;
    }

    /**
     * @param  array<int, AnggotaKoperasi>  $anggota
     */
    private function seedSimpanan(array $anggota): void
    {
        foreach ($anggota as $member) {
            $alreadySeeded = DB::table('transaksi_simpanan')
                ->where('anggota_id', $member->id)
                ->where('keterangan', 'like', self::MARKER . '%')
                ->exists();

            if ($alreadySeeded) {
                continue;
            }

            $entries = [
                ['Pokok', 100000, 5],
                ['Wajib', 50000, 4],
                ['Wajib', 50000, 3],
                ['Sukarela', 250000, 2],
            ];

            foreach ($entries as [$jenis, $nominal, $monthsAgo]) {
                DB::table('transaksi_simpanan')->insert([
                    'anggota_id' => $member->id,
                    'jenis_simpanan' => $jenis,
                    'arah' => 'MASUK',
                    'nominal' => $nominal,
                    'status' => 'Aktif',
                    'tanggal_transaksi' => now()->subMonths($monthsAgo)->toDateString(),
                    'keterangan' => self::MARKER . ' Simpanan ' . $jenis,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Saldo anggota mengikuti cara SimpananController menghitungnya.
            $member->simpanan_pokok += 100000;
            $member->simpanan_wajib += 100000;
            $member->simpanan_sukarela += 250000;
            $member->total_saldo = $member->simpanan_pokok + $member->simpanan_wajib + $member->simpanan_sukarela;
            $member->save();
        }
    }

    /**
     * @param  array<int, AnggotaKoperasi>  $anggota
     */
    private function seedPinjaman(array $anggota): void
    {
        $loans = [
            // Pinjaman aktif milik akun anggota demo (bisa dicoba bayar cicilan / pelunasan).
            [$anggota[0], 2000000, 10, 'Aktif', 'Disetujui', 2],
            // Pengajuan baru menunggu persetujuan admin.
            [$anggota[1], 1500000, 6, 'Pengajuan', 'Menunggu', 0],
        ];

        foreach ($loans as [$member, $nominal, $tenor, $status, $persetujuan, $dibayar]) {
            $alreadySeeded = DB::table('pinjaman')
                ->where('anggota_id', $member->id)
                ->where('keterangan', 'like', self::MARKER . '%')
                ->exists();

            if ($alreadySeeded) {
                continue;
            }

            // Perhitungan mengikuti PinjamanController::store.
            $persen = PengaturanBunga::persenUntuk('Pegawai');
            $totalBunga = (int) round($nominal * ($persen / 100) * $tenor);
            $sisa = (int) round($nominal * (($tenor - $dibayar) / $tenor)) + $totalBunga;

            DB::table('pinjaman')->insert([
                'anggota_id' => $member->id,
                'nominal_pinjaman' => $nominal,
                'tenor' => $tenor,
                'kategori_debitur' => 'Pegawai',
                'persentase_bunga' => $persen,
                'total_bunga' => $totalBunga,
                'jumlah_cicilan_dibayar' => $dibayar,
                'sisa_pinjaman' => $sisa,
                'tanggal_pengajuan' => now()->subMonths($dibayar)->toDateString(),
                'status' => $status,
                'status_persetujuan' => $persetujuan,
                'metode_pencairan' => 'Transfer',
                'keterangan' => self::MARKER . ' Pinjaman demo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function seedKasUsaha(): void
    {
        if (DB::table('transaksi_kas_usaha')->where('keterangan', 'like', self::MARKER . '%')->exists()) {
            return;
        }

        $entries = [
            ['PENERIMAAN', 'Penjualan unit usaha', 750000, 20],
            ['PENGELUARAN', 'Pembelian stok barang', 400000, 15],
            ['PENERIMAAN', 'Jasa layanan anggota', 300000, 5],
        ];

        foreach ($entries as [$jenis, $keterangan, $nominal, $daysAgo]) {
            DB::table('transaksi_kas_usaha')->insert([
                'tanggal' => now()->subDays($daysAgo),
                'jenis_transaksi' => $jenis,
                'keterangan' => self::MARKER . ' ' . $keterangan,
                'nominal' => $nominal,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
