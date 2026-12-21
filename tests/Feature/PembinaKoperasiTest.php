<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pembina di koperasi: hanya melihat data + mengajukan setoran simpanan dengan akunnya sendiri.
 */
class PembinaKoperasiTest extends TestCase
{
    use RefreshDatabase;

    private function akun(UserRole $role): User
    {
        return User::factory()->create(['role' => $role->value, 'email_verified_at' => now()]);
    }

    public function test_pembina_melihat_halaman_koperasi_tanpa_tombol_ubah(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        foreach (['anggota', 'simpanan', 'pinjaman', 'kas-usaha'] as $halaman) {
            $this->get('/koperasi/' . $halaman)->assertOk();
        }

        $this->get('/koperasi/anggota')->assertDontSee('onclick="openImportAnggotaModal()"', false)->assertDontSee('+ Tambah Anggota');
        $this->get('/koperasi/simpanan')->assertDontSee('onclick="openNewTransactionModal()"', false);
        $this->get('/koperasi/pinjaman')->assertDontSee('onclick="openNewLoanModal()"', false);
        $this->get('/koperasi/kas-usaha')->assertDontSee('onclick="openNewTransactionModal()"', false);
    }

    public function test_admin_koperasi_tetap_melihat_tombol_ubah(): void
    {
        $this->actingAs($this->akun(UserRole::ADMIN_KOPERASI));

        $this->get('/koperasi/anggota')->assertOk()->assertSee('+ Tambah Anggota');
        $this->get('/koperasi/simpanan')->assertOk()->assertSee('Tambah Simpanan');
        $this->get('/koperasi/pinjaman')->assertOk()->assertSee('Tambah Pengajuan');
        $this->get('/koperasi/kas-usaha')->assertOk()->assertSee('Tambah Transaksi');
    }

    public function test_pembina_tidak_bisa_laporan_dan_aksi_ubah(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        $this->get('/koperasi/laporan')->assertForbidden();
        $this->get('/koperasi/pengaturan-bunga')->assertForbidden();
        $this->get('/koperasi/pelunasan')->assertForbidden();
        $this->get('/koperasi/verifikasi')->assertForbidden();
        $this->post('/koperasi/anggota', ['nama' => 'x'])->assertForbidden();
        $this->post('/koperasi/simpanan', ['nominal' => 1000])->assertForbidden();
        $this->post('/koperasi/pinjaman', ['nominal_pinjaman' => 1000])->assertForbidden();
        $this->post('/koperasi/kas-usaha', ['nominal' => 1000])->assertForbidden();
        // portal anggota penuh (pinjaman, dll.) bukan untuk Pembina
        $this->get('/koperasi/member/pinjaman')->assertForbidden();
        $this->post('/koperasi/member/pinjaman', [])->assertForbidden();
    }

    public function test_pembina_mengajukan_simpanan_tanpa_akun_baru(): void
    {
        Storage::fake('local');
        $pembina = $this->akun(UserRole::PEMBINA);
        $this->actingAs($pembina);
        $jumlahAkun = User::count();

        $this->get('/koperasi/simpanan-saya')->assertOk()->assertSee('Simpanan Saya');
        $this->assertNull(AnggotaKoperasi::where('user_id', $pembina->id)->first(), 'Membuka halaman tidak membuat anggota.');

        $this->post('/koperasi/simpanan-saya', [
            'jenis_simpanan' => 'Sukarela',
            'nominal' => '250000',
            'tanggal_transaksi' => now()->toDateString(),
            'bukti_transfer' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('koperasi.simpanan-saya.index'));

        $anggota = AnggotaKoperasi::where('user_id', $pembina->id)->first();
        $this->assertNotNull($anggota, 'Profil anggota dibuat saat setoran pertama.');
        $this->assertSame(AnggotaKoperasi::JENIS_UMUM, $anggota->jenis_keanggotaan);

        $tx = TransaksiSimpanan::termasukMenunggu()->where('anggota_id', $anggota->id)->first();
        $this->assertNotNull($tx);
        $this->assertSame('Menunggu', $tx->status);
        $this->assertSame(250000, (int) $tx->nominal);
        $this->assertSame(0, (int) $anggota->fresh()->total_saldo, 'Saldo baru bertambah setelah admin memverifikasi.');
        $this->assertSame($jumlahAkun, User::count(), 'Tidak ada akun baru yang dibuat.');
        $this->assertSame(1, DB::table('pengajuan_verifikasi')->where('transaksi_simpanan_id', $tx->id)->count());
    }

    public function test_pembina_tanpa_menu_pengawas_dan_dashboard_tanpa_tombol_tambah(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        $this->get(route('koperasi.pengawas.dashboard'))->assertForbidden();
        $halaman = $this->get('/koperasi/dashboard')->assertOk();
        $halaman->assertDontSee('Pengawas Koperasi')->assertDontSee('Transaksi Baru')->assertDontSee('Unduh Laporan');
        $halaman->assertSee('Dashboard Koperasi');

        $this->actingAs($this->akun(UserRole::ADMIN_KOPERASI));
        $this->get('/koperasi/dashboard')->assertOk()->assertSee('Transaksi Baru')->assertSee('Unduh Laporan');
    }

    public function test_role_lain_tidak_bisa_memakai_simpanan_saya(): void
    {
        $this->actingAs($this->akun(UserRole::PENGAWAS_KOPERASI));
        $this->get('/koperasi/simpanan-saya')->assertForbidden();
        $this->post('/koperasi/simpanan-saya', [])->assertForbidden();
    }
}
