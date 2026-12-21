<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pembina = hanya melihat: laporan keuangan (pemasukan, pengeluaran, penyusutan), aset, dan koperasi.
 * Pesan massal, daftar pengguna, dan semua halaman kelola/entri tidak boleh dibuka.
 */
class PembinaViewOnlyTest extends TestCase
{
    use RefreshDatabase;

    private function akun(UserRole $role): User
    {
        return User::factory()->create(['role' => $role->value, 'email_verified_at' => now()]);
    }

    public function test_pembina_bisa_melihat_laporan_keuangan_dan_penyusutan(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        foreach ([
            'finance.dashboard', 'finance.invoice.index', 'finance.depreciation.index',
            'finance.report.balance-sheet', 'finance.report.profit-loss', 'finance.report.general-ledger',
            'finance.report.snapshots', 'asset-management.index', 'koperasi.dashboard',
        ] as $nama) {
            $this->get(route($nama))->assertOk();
        }
    }

    public function test_pembina_tidak_bisa_membuka_pesan_massal_pengguna_dan_halaman_kelola(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        foreach ([
            'admin.blast.index', 'admin.announcements.index', 'admin.reminders.index', 'user-database',
            'finance.report.index', 'finance.accounts.index', 'finance.invoice.create',
            'finance.report.balance-sheet.manage', 'finance.report.profit-loss.manage', 'finance.report.general-ledger.manage',
        ] as $nama) {
            $url = \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : url($nama);
            $this->get($url)->assertForbidden();
        }
    }

    public function test_pembina_tidak_bisa_mengubah_data_keuangan(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        $this->post(route('finance.invoice.store'), [])->assertForbidden();
        $this->post(route('finance.depreciation.calc'), [])->assertForbidden();
        $this->post(route('finance.report.store'), [])->assertForbidden();
        $this->post(route('finance.accounts.store'), [])->assertForbidden();
        $this->post(route('finance.report.balance-sheet.import'), [])->assertForbidden();
        $this->post('/admin/blast/email/send', [])->assertForbidden();
    }

    public function test_dashboard_keuangan_tanpa_tombol_entri_untuk_pembina_tapi_ada_untuk_finance(): void
    {
        $link = 'href="' . route('finance.report.index') . '"';

        $this->actingAs($this->akun(UserRole::PEMBINA));
        $this->get(route('finance.dashboard'))->assertOk()->assertDontSee($link, false);

        $this->actingAs($this->akun(UserRole::FINANCE));
        $this->get(route('finance.dashboard'))->assertOk()->assertSee($link, false);
    }

    public function test_finance_dan_it_support_tetap_bisa_membuka_halaman_entri_dan_bagan_akun(): void
    {
        foreach ([UserRole::FINANCE, UserRole::IT_SUPPORT, UserRole::SYSTEM_MANAGEMENT] as $role) {
            $this->actingAs($this->akun($role));
            $this->get(route('finance.report.index'))->assertOk();
            $this->get(route('finance.accounts.index'))->assertOk();
            $this->get(route('finance.report.balance-sheet.manage'))->assertOk();
        }
    }

    public function test_tombol_hapus_semua_hanya_tampil_untuk_yang_berhak(): void
    {
        foreach (['general-ledger' => 'finance.report.general-ledger', 'balance-sheet' => 'finance.report.balance-sheet', 'profit-loss' => 'finance.report.profit-loss'] as $jenis => $halaman) {
            $form = 'action="' . route("finance.report.{$jenis}.delete-all") . '"';

            $this->actingAs($this->akun(UserRole::PEMBINA));
            $this->get(route($halaman))->assertOk()->assertDontSee($form, false);

            $this->actingAs($this->akun(UserRole::FINANCE));
            $this->get(route($halaman))->assertOk()->assertSee($form, false);
        }
    }

    public function test_halaman_yang_dibuka_pembina_tidak_memuat_tombol_atau_form_hapus(): void
    {
        $this->actingAs($this->akun(UserRole::PEMBINA));

        foreach ([
            'finance.dashboard', 'finance.invoice.index', 'finance.depreciation.index', 'finance.report.snapshots',
            'finance.report.balance-sheet', 'finance.report.profit-loss', 'finance.report.general-ledger',
            'asset-management.index', 'maintenance-report.index',
            'koperasi.dashboard', 'koperasi.anggota.index', 'koperasi.simpanan.index', 'koperasi.pinjaman.index', 'koperasi.kas-usaha.index',
        ] as $nama) {
            $this->get(route($nama))
                ->assertOk()
                ->assertDontSee('value="DELETE"', false)
                ->assertDontSee('Delete All', false)
                ->assertDontSee('id="deleteConfirmModal"', false);
        }
    }
}
