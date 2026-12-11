<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Integrasi koperasi ke dashboard superadmin / unit bisnis, serta perbaikan pencatatan keuangan.
 */
class KoperasiIntegrasiSuperadminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->seed(KoperasiDemoSeeder::class);
        $this->admin = User::where('email', 'admin.koperasi@ypik.local')->firstOrFail();
    }

    private function user(UserRole $role, string $email): User
    {
        return User::create([
            'name' => $role->value, 'nama_lengkap' => $role->value, 'email' => $email,
            'password' => Hash::make('SecretPass123'), 'role' => $role->value, 'email_verified_at' => now(),
        ]);
    }

    private function as(User $user): static
    {
        $this->app['auth']->forgetGuards();

        return $this->actingAs($user);
    }

    private function anggotaBaru(string $kode, int $sukarela = 0): AnggotaKoperasi
    {
        return AnggotaKoperasi::create([
            'id_anggota' => $kode, 'nama' => 'Anggota ' . $kode, 'no_hp' => '0812' . random_int(100000, 999999),
            'tanggal_join' => now()->toDateString(), 'simpanan_pokok' => 0, 'simpanan_wajib' => 0,
            'simpanan_sukarela' => $sukarela, 'total_saldo' => $sukarela,
        ]);
    }

    private function pinjamanAktif(AnggotaKoperasi $anggota, int $nominal, int $tenor, $pencairan): Pinjaman
    {
        return Pinjaman::create([
            'anggota_id' => $anggota->id, 'nominal_pinjaman' => $nominal, 'tenor' => $tenor,
            'kategori_debitur' => 'Pegawai', 'persentase_bunga' => 0, 'total_bunga' => 0,
            'jumlah_cicilan_dibayar' => 0, 'sisa_pinjaman' => $nominal,
            'tanggal_pengajuan' => $pencairan->copy()->toDateString(), 'tanggal_pencairan' => $pencairan,
            'status' => 'Aktif', 'status_persetujuan' => 'Disetujui',
            'metode_pencairan' => 'DANA', 'nomor_akun_pencairan' => '081200000000',
        ]);
    }

    public function test_superadmin_dashboard_loads_koperasi_business_unit_data_from_database(): void
    {
        $itSupport = $this->user(UserRole::IT_SUPPORT, 'it.support.kop@example.test');
        $expectedAnggota = AnggotaKoperasi::count();
        $expectedSimpanan = (int) AnggotaKoperasi::sum('simpanan_pokok') + (int) AnggotaKoperasi::sum('simpanan_wajib') + (int) AnggotaKoperasi::sum('simpanan_sukarela');
        $this->assertGreaterThan(0, $expectedSimpanan, 'Seeder demo harus punya data simpanan');

        $html = $this->as($itSupport)->get(route('dashboard.index'))->assertOk()->getContent();
        $this->assertStringContainsString('Unit Bisnis Koperasi', $html);
        $this->assertStringContainsString('chart-koperasi', $html);

        $json = $this->as($itSupport)->getJson(route('dashboard.chart-data'))->assertOk()->json();
        $this->assertTrue($json['showKoperasiWidgets']);
        $this->assertSame($expectedAnggota, $json['koperasiSummary']['jumlah_anggota']);
        $this->assertSame($expectedSimpanan, $json['koperasiSummary']['total_simpanan']);
        $this->assertCount(6, $json['koperasiChart']['labels']);
    }

    public function test_sistem_management_overview_shows_koperasi_unit(): void
    {
        $sm = $this->user(UserRole::SYSTEM_MANAGEMENT, 'sm.kop@example.test');

        $html = $this->as($sm)->get(route('system-management.index'))->assertOk()->getContent();
        $this->assertStringContainsString('Unit Bisnis: Koperasi', $html);

        $this->as($sm)->get(route('dashboard.index'))->assertOk()->assertSee('Unit Bisnis Koperasi');
    }

    public function test_koperasi_widget_respects_role_permission(): void
    {
        $finance = $this->user(UserRole::FINANCE, 'finance.kop@example.test');
        $this->as($finance)->get(route('dashboard.index'))->assertOk()->assertDontSee('Unit Bisnis Koperasi');
        $this->assertFalse($this->as($finance)->getJson(route('dashboard.chart-data'))->json('showKoperasiWidgets'));
        $this->assertNull($this->as($finance)->getJson(route('dashboard.chart-data'))->json('koperasiSummary'));

        $pembina = $this->user(UserRole::PEMBINA, 'pembina.kop@example.test');
        $this->as($pembina)->get(route('dashboard.index'))->assertOk()->assertSee('Unit Bisnis Koperasi');
    }

    public function test_admin_flows_write_ledger_and_payment_history(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $anggota = $this->anggotaBaru('AGT-950');

        // Setoran simpanan oleh admin tercatat di jurnal
        $this->as($this->admin)->post(route('koperasi.simpanan.store'), [
            'anggota_id' => $anggota->id, 'jenis_simpanan' => 'Wajib', 'nominal' => 100000,
            'tanggal_transaksi' => now()->toDateString(), 'status' => 'Aktif',
        ])->assertSessionHasNoErrors();
        $tx = TransaksiSimpanan::where('anggota_id', $anggota->id)->firstOrFail();
        $this->assertDatabaseHas('jurnal_keuangan', ['referensi_tipe' => TransaksiSimpanan::class, 'referensi_id' => $tx->id, 'jenis' => 'SETORAN_SIMPANAN', 'nominal' => 100000]);

        // Edit setoran memperbarui entri jurnal yang sama
        $this->as($this->admin)->put(route('koperasi.simpanan.update', $tx), [
            'nominal' => 150000, 'tanggal_transaksi' => now()->toDateString(), 'status' => 'Aktif',
        ])->assertSessionMissing('error');
        $this->assertSame(1, DB::table('jurnal_keuangan')->where('referensi_tipe', TransaksiSimpanan::class)->where('referensi_id', $tx->id)->count());
        $this->assertEquals(150000, DB::table('jurnal_keuangan')->where('referensi_tipe', TransaksiSimpanan::class)->where('referensi_id', $tx->id)->value('nominal'));
        $this->assertEquals(150000, $anggota->fresh()->simpanan_wajib);

        // Pengajuan -> ACC -> cicilan -> pelunasan
        $pinjaman = Pinjaman::create([
            'anggota_id' => $anggota->id, 'nominal_pinjaman' => 600000, 'tenor' => 3,
            'jumlah_cicilan_dibayar' => 0, 'sisa_pinjaman' => 600000, 'tanggal_pengajuan' => now()->toDateString(),
            'status' => 'Pengajuan', 'status_persetujuan' => 'Menunggu',
            'metode_pencairan' => 'OVO', 'nomor_akun_pencairan' => '081211110000',
        ]);
        $this->as($this->admin)->post(route('koperasi.pinjaman.acc', $pinjaman), ['persen_bunga' => 0, 'alasan_bunga' => 'Uji: tanpa bunga'])->assertSessionMissing('error');
        $this->assertNotNull($pinjaman->fresh()->tanggal_pencairan);
        $this->assertDatabaseHas('jurnal_keuangan', ['referensi_tipe' => Pinjaman::class, 'referensi_id' => $pinjaman->id, 'jenis' => 'PENCAIRAN_PINJAMAN', 'arah' => 'KELUAR', 'nominal' => 600000]);

        // ACC kedua ditolak (tidak mencairkan dua kali)
        $this->as($this->admin)->post(route('koperasi.pinjaman.acc', $pinjaman), ['persen_bunga' => 0])->assertSessionHas('error');
        $this->assertSame(1, DB::table('jurnal_keuangan')->where('jenis', 'PENCAIRAN_PINJAMAN')->where('referensi_id', $pinjaman->id)->count());

        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $pinjaman), [
            'tanggal_pembayaran' => now()->toDateString(), 'cicilan_ke' => 1,
            'bukti_transfer' => \Illuminate\Http\UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionMissing('error');
        $this->assertDatabaseHas('pembayaran_cicilan', ['pinjaman_id' => $pinjaman->id, 'nominal_pokok' => 200000]);
        $this->assertEquals(400000, $pinjaman->fresh()->sisa_pinjaman);

        $this->as($this->admin)->post(route('koperasi.pelunasan.store', $pinjaman), [
            'bukti_transfer' => \Illuminate\Http\UploadedFile::fake()->image('lunas.png'),
        ])->assertSessionMissing('error');
        $this->assertSame('Lunas', $pinjaman->fresh()->status);
        $this->assertEquals(600000, (int) DB::table('pembayaran_cicilan')->where('pinjaman_id', $pinjaman->id)->sum('nominal_pokok'));
        $this->assertSame(2, DB::table('jurnal_keuangan')->where('jenis', 'ANGSURAN_PINJAMAN')->where('anggota_id', $anggota->id)->count());

        // Dashboard: total terbayar tidak boleh negatif / salah
        $ringkasan = \App\Services\Koperasi\KoperasiSummaryService::ringkasan();
        $this->assertGreaterThanOrEqual(600000, $ringkasan['pinjaman_terbayar']);
    }

    public function test_editing_a_withdrawal_adjusts_balance_in_the_right_direction(): void
    {
        $anggota = $this->anggotaBaru('AGT-951', 500000);
        $penarikan = TransaksiSimpanan::create([
            'anggota_id' => $anggota->id, 'jenis_simpanan' => 'Sukarela', 'nominal' => 100000, 'arah' => 'KELUAR',
            'status' => 'Aktif', 'tanggal_transaksi' => now()->toDateString(),
        ]);
        $anggota->update(['simpanan_sukarela' => 400000, 'total_saldo' => 400000]);

        // Penarikan dikoreksi 100rb -> 150rb: saldo harus TURUN 50rb (dulu malah naik)
        $this->as($this->admin)->put(route('koperasi.simpanan.update', $penarikan), [
            'nominal' => 150000, 'tanggal_transaksi' => now()->toDateString(), 'status' => 'Aktif',
        ])->assertSessionMissing('error');
        $this->assertEquals(350000, $anggota->fresh()->simpanan_sukarela);
        $this->assertDatabaseHas('jurnal_keuangan', ['referensi_id' => $penarikan->id, 'referensi_tipe' => TransaksiSimpanan::class, 'jenis' => 'PENARIKAN_SIMPANAN', 'arah' => 'KELUAR', 'nominal' => 150000]);

        // Koreksi yang membuat saldo negatif ditolak
        $this->as($this->admin)->put(route('koperasi.simpanan.update', $penarikan), [
            'nominal' => 9000000, 'tanggal_transaksi' => now()->toDateString(), 'status' => 'Aktif',
        ])->assertSessionHas('error');
        $this->assertEquals(350000, $anggota->fresh()->simpanan_sukarela);
    }

    public function test_daily_denda_command_marks_late_loans_and_payment_restores_status(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        DB::table('pengaturan_bunga')->update(['denda_persen' => 2]);
        $anggota = $this->anggotaBaru('AGT-952');
        $telat = $this->pinjamanAktif($anggota, 1200000, 12, now()->subMonths(2)->subDays(3));

        $this->artisan('koperasi:hitung-denda')->assertSuccessful();
        $telat->refresh();
        $this->assertSame('Menunggak', $telat->status);
        $this->assertGreaterThan(0, (int) $telat->denda);
        $this->assertDatabaseHas('activity_logs', ['aktivitas' => 'denda_otomatis', 'subject_id' => (string) $telat->id]);

        // Bayar 1 cicilan: cicilan + denda tertagih keluar dari sisa pinjaman
        $sisaSebelum = (int) $telat->sisa_pinjaman;
        $dendaSebelum = (int) $telat->denda;
        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $telat), [
            'tanggal_pembayaran' => now()->toDateString(), 'cicilan_ke' => 1,
            'bukti_transfer' => \Illuminate\Http\UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionMissing('error');
        $telat->refresh();
        $this->assertSame(1, (int) $telat->jumlah_cicilan_dibayar);
        $this->assertDatabaseHas('pembayaran_cicilan', ['pinjaman_id' => $telat->id, 'nominal_pokok' => 100000, 'denda' => $dendaSebelum]);

        // Masih telat 1 bulan lagi -> tetap Menunggak dengan denda baru; jika tidak telat -> Aktif
        $this->assertContains($telat->status, ['Aktif', 'Menunggak']);
        $this->assertSame(
            $sisaSebelum - 100000 - $dendaSebelum + (int) $telat->denda,
            (int) $telat->sisa_pinjaman
        );
    }

    public function test_due_date_counts_from_disbursement_not_application(): void
    {
        DB::table('pengaturan_bunga')->update(['denda_persen' => 2]);
        $anggota = $this->anggotaBaru('AGT-953');
        // Diajukan 3 bulan lalu tetapi baru dicairkan hari ini -> belum jatuh tempo.
        $pinjaman = $this->pinjamanAktif($anggota, 900000, 9, now());
        $pinjaman->update(['tanggal_pengajuan' => now()->subMonths(3)->toDateString()]);

        $this->assertSame(0, $pinjaman->fresh()->hitungDenda());
    }

    public function test_denda_sync_also_runs_once_a_day_without_scheduler(): void
    {
        DB::table('pengaturan_bunga')->update(['denda_persen' => 2]);
        Cache::flush();
        $anggota = $this->anggotaBaru('AGT-954');
        $telat = $this->pinjamanAktif($anggota, 600000, 6, now()->subMonths(3));

        $this->as($this->admin)->get(route('koperasi.dashboard'))->assertOk();
        $this->assertSame('Menunggak', $telat->fresh()->status);
    }

    public function test_user_text_is_escaped_before_entering_html_tables(): void
    {
        $html = $this->as($this->admin)->get(route('koperasi.laporan.index'))->assertOk()->getContent();
        $this->assertStringContainsString('window.kopEsc', $html);
        $this->assertStringContainsString('${kopEsc(item.keterangan)}', $html);
        $this->assertStringNotContainsString('${item.keterangan}', $html);

        foreach (['koperasi.kas-usaha.index' => 'tx.keterangan', 'koperasi.pinjaman.index' => 'name', 'koperasi.simpanan.index' => 'tx.name'] as $route => $field) {
            $page = $this->as($this->admin)->get(route($route))->assertOk()->getContent();
            $this->assertStringContainsString('${kopEsc(' . $field . ')}', $page, $route);
        }
    }

    public function test_anggota_can_request_password_reset_otp(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $anggota = User::where('email', 'anggota.koperasi@ypik.local')->firstOrFail();

        $this->post(route('password.email'), ['email' => $anggota->email])->assertSessionHasNoErrors();

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\Koperasi\OtpMail::class);
    }

    public function test_anggota_with_active_loan_cannot_be_deleted(): void
    {
        $anggota = $this->anggotaBaru('AGT-955');
        $this->pinjamanAktif($anggota, 500000, 5, now());

        $this->as($this->admin)->delete(route('koperasi.anggota.destroy', $anggota))->assertSessionHas('error');
        $this->assertNotNull($anggota->fresh());
        $this->assertSame(1, Pinjaman::where('anggota_id', $anggota->id)->count());
    }

    public function test_rejected_member_deposit_never_changes_balance(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $memberUser = $this->user(UserRole::ANGGOTA_KOPERASI, 'setoran.tolak@example.test');
        $anggota = $this->anggotaBaru('AGT-950');
        $anggota->update(['user_id' => $memberUser->id]);

        $this->as($memberUser)->post(route('koperasi.member.surat-ketentuan.setujui'), ['konfirmasi' => '1']);
        $this->as($memberUser)->post(route('koperasi.member.simpanan.store'), [
            'jenis_simpanan' => 'Wajib', 'nominal' => '50.000', 'tanggal_transaksi' => now()->toDateString(),
            'bukti_transfer' => \Illuminate\Http\UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionHasNoErrors();

        // Tanpa bukti transfer ditolak validasi
        $this->as($memberUser)->post(route('koperasi.member.simpanan.store'), [
            'jenis_simpanan' => 'Wajib', 'nominal' => '50.000', 'tanggal_transaksi' => now()->toDateString(),
        ])->assertSessionHasErrors('bukti_transfer');

        $verifikasi = \App\Models\Koperasi\PengajuanVerifikasi::where('jenis', 'Setoran')->where('user_id', $memberUser->id)->firstOrFail();
        $this->as($this->admin)->get(route('koperasi.verifikasi.index', ['jenis' => 'Setoran']))->assertOk()->assertSee('Rp50.000');

        $this->as($this->admin)->post(route('koperasi.verifikasi.tolak', $verifikasi), ['catatan_admin' => 'Bukti tidak jelas'])
            ->assertSessionHas('success');
        $this->assertSame('Ditolak', TransaksiSimpanan::termasukMenunggu()->findOrFail($verifikasi->transaksi_simpanan_id)->status);

        // Tidak bisa disetujui setelah ditolak
        $this->as($this->admin)->post(route('koperasi.verifikasi.setujui', $verifikasi))->assertSessionHas('error');
        $this->assertSame(0, (int) $anggota->fresh()->total_saldo);
        $this->assertSame(0, TransaksiSimpanan::where('anggota_id', $anggota->id)->count());
        $this->as($memberUser)->get(route('koperasi.member.simpanan'))->assertOk()->assertSee('Ditolak');
    }

    public function test_laporan_totals_use_direction_and_only_disbursed_loans(): void
    {
        $totals = function () {
            $view = $this->as($this->admin)->get(route('koperasi.laporan.index'))->assertOk();

            return [(int) $view->viewData('realTotalPemasukan'), (int) $view->viewData('realTotalPengeluaran')];
        };
        [$inAwal, $outAwal] = $totals();

        $anggota = $this->anggotaBaru('AGT-960', 300000);
        TransaksiSimpanan::create(['anggota_id' => $anggota->id, 'jenis_simpanan' => 'Sukarela', 'arah' => 'MASUK',
            'nominal' => 300000, 'status' => 'Aktif', 'tanggal_transaksi' => now()->toDateString()]);
        TransaksiSimpanan::create(['anggota_id' => $anggota->id, 'jenis_simpanan' => 'Sukarela', 'arah' => 'KELUAR',
            'nominal' => 100000, 'status' => 'Aktif', 'tanggal_transaksi' => now()->toDateString()]);
        // Setoran yang masih menunggu verifikasi tidak dihitung
        TransaksiSimpanan::create(['anggota_id' => $anggota->id, 'jenis_simpanan' => 'Sukarela', 'arah' => 'MASUK',
            'nominal' => 999000, 'status' => 'Menunggu', 'tanggal_transaksi' => now()->toDateString()]);

        // Pengajuan yang belum dicairkan tidak boleh masuk pengeluaran
        $pengajuan = $this->pinjamanAktif($anggota, 5000000, 5, now());
        $pengajuan->update(['status' => 'Pengajuan', 'status_persetujuan' => 'Menunggu']);

        $aktif = $this->pinjamanAktif($this->anggotaBaru('AGT-961'), 1000000, 2, now());
        \App\Services\Koperasi\LedgerService::catatPembayaranPinjaman($aktif, 500000, 10000, now()->toDateString(), null, 'Cicilan 1');

        [$inAkhir, $outAkhir] = $totals();
        $this->assertSame(300000 + 510000, $inAkhir - $inAwal);
        $this->assertSame(100000 + 1000000, $outAkhir - $outAwal);

        $csv = $this->as($this->admin)->get(route('koperasi.laporan.export', 'csv'))->assertOk()->getContent();
        $this->assertStringContainsString('PENARIKAN SIMPANAN', $csv);
        $this->assertStringContainsString('-100000', $csv);
        $this->assertStringContainsString('ANGSURAN PINJAMAN', $csv);
        $this->assertStringNotContainsString('-5000000', $csv);
        $this->assertStringNotContainsString('999000', $csv);
    }
}
