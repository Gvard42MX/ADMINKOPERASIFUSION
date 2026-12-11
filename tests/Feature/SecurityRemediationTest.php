<?php

namespace Tests\Feature;

use App\Mail\Koperasi\NotifikasiTagihanPinjamanMail;
use App\Mail\Koperasi\OtpMail;
use App\Models\Koperasi\ActivityLog;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\JurnalKeuangan;
use App\Models\Koperasi\PembayaranCicilan;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\PengaturanBunga;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

/**
 * Uji regresi perbaikan keamanan hasil audit OWASP (F-01, F-02, F-03, F-06, F-07).
 * Setiap uji memastikan celah yang sebelumnya dapat direproduksi kini tertutup.
 */
class SecurityRemediationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $anggotaUser;
    private User $petugasPelunasan;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Storage::fake('local');
        $this->seed(KoperasiDemoSeeder::class);
        $this->admin = User::where('email', 'admin.koperasi@ypik.local')->firstOrFail();
        $this->anggotaUser = User::where('email', 'anggota.koperasi@ypik.local')->firstOrFail();
        $this->petugasPelunasan = User::where('email', 'admin.pelunasan@ypik.local')->firstOrFail();
    }

    private function as(User $user): static
    {
        $this->app['auth']->forgetGuards();

        return $this->actingAs($user);
    }

    private function png(string $nama = 'bukti.png', string $warna = 'mNkYPhfDwAChwGA60e6kg'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42' . $warna . 'AAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nama, $bytes);
    }

    private function pinjamanAktifDemo(): Pinjaman
    {
        return Pinjaman::where('anggota_id', $this->anggotaUser->anggota->id)
            ->whereIn('status', ['Aktif', 'Menunggak'])
            ->firstOrFail();
    }

    private function tokenAdmin(): string
    {
        $token = $this->postJson('/api/v1/tokens', [
            'email' => $this->admin->email,
            'password' => 'TestingOnly-Koperasi-123',
        ])->assertCreated()->json('data.token');
        $this->app['auth']->forgetGuards();

        return $token;
    }

    private function registrasi(string $email, string $nik): void
    {
        $this->withSession(['captcha_code' => 'ABCDE'])->post('/register', [
            'nama_lengkap' => 'Pendaftar Uji',
            'nik' => $nik,
            'email' => $email,
            'alamat' => 'Alamat pendaftar untuk pengujian',
            'no_hp' => '081299990000',
            'password' => 'Pendaftar-Pass-987',
            'captcha' => 'ABCDE',
        ])->assertRedirect(route('register.verify'));

        $otp = null;
        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$otp, $email) {
            if ($mail->hasTo($email)) {
                $otp = $mail->otp;
                return true;
            }
            return false;
        });

        $this->withSession(['register_email' => $email])
            ->post('/register/verify', ['otp' => $otp])
            ->assertRedirect(route('login'));
    }

    // ------------------------------------------------------------------ F-01

    public function test_registration_with_existing_member_nik_does_not_link_account(): void
    {
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-DEMO-002')->firstOrFail();
        $this->assertNull($anggota->user_id);

        $this->registrasi('pendaftar.nik@example.test', $anggota->nik);

        $pendaftar = User::where('email', 'pendaftar.nik@example.test')->firstOrFail();
        $this->assertNotNull($pendaftar->email_verified_at);
        $this->assertNull($pendaftar->fresh()->anggota, 'akun tidak boleh tertaut hanya karena NIK sama');
        $this->assertNull($anggota->fresh()->user_id);
        $this->assertDatabaseHas('activity_logs', ['aktivitas' => 'registrasi_anggota_menunggu_penautan']);

        // Portal anggota tidak menampilkan data anggota lain.
        $this->as($pendaftar)->get(route('koperasi.member.dashboard'))->assertOk()->assertDontSee($anggota->nama);
        $this->as($pendaftar)->get(route('koperasi.member.profil'))->assertOk();
        $this->as($pendaftar)->get(route('koperasi.member.pinjaman'))->assertNotFound();
    }

    public function test_account_is_linked_only_after_admin_approves_identity_verification(): void
    {
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-DEMO-002')->firstOrFail();
        $this->registrasi('pemilik.nik@example.test', $anggota->nik);
        $pendaftar = User::where('email', 'pemilik.nik@example.test')->firstOrFail();

        $this->as($pendaftar)->post(route('koperasi.member.profil.verifikasi'), [
            'jenis' => PengajuanVerifikasi::JENIS_IDENTITAS,
            'bukti' => $this->png('ktp.png'),
        ])->assertSessionHas('success');
        $this->assertNull($anggota->fresh()->user_id, 'mengunggah KTP saja belum menautkan akun');

        $verifikasi = PengajuanVerifikasi::where('user_id', $pendaftar->id)->firstOrFail();

        // Admin melihat data anggota yang akan ditautkan sebelum menyetujui.
        $this->as($this->admin)->get(route('koperasi.verifikasi.index'))->assertOk()->assertSee('AGT-DEMO-002');

        $this->as($this->admin)->post(route('koperasi.verifikasi.setujui', $verifikasi))->assertSessionHas('success');
        $this->assertSame($pendaftar->id, $anggota->fresh()->user_id);
        $this->assertDatabaseHas('activity_logs', ['aktivitas' => 'tautkan_akun_anggota', 'subject_id' => (string) $anggota->id]);

        // Persetujuan kedua ditolak (sudah diproses).
        $this->as($this->admin)->post(route('koperasi.verifikasi.setujui', $verifikasi))->assertSessionHas('error');
    }

    public function test_rejected_identity_verification_never_links_account(): void
    {
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-DEMO-002')->firstOrFail();
        $this->registrasi('palsu.nik@example.test', $anggota->nik);
        $pendaftar = User::where('email', 'palsu.nik@example.test')->firstOrFail();

        $this->as($pendaftar)->post(route('koperasi.member.profil.verifikasi'), [
            'jenis' => PengajuanVerifikasi::JENIS_IDENTITAS,
            'bukti' => $this->png('ktp.png'),
        ]);
        $verifikasi = PengajuanVerifikasi::where('user_id', $pendaftar->id)->firstOrFail();

        $this->as($this->admin)->post(route('koperasi.verifikasi.tolak', $verifikasi), ['catatan_admin' => 'KTP tidak sesuai'])
            ->assertSessionHas('success');
        $this->assertNull($anggota->fresh()->user_id);
        $this->as($this->admin)->post(route('koperasi.verifikasi.setujui', $verifikasi))->assertSessionHas('error');
        $this->assertNull($anggota->fresh()->user_id);
    }

    public function test_loan_reminder_is_not_sent_to_unlinked_account_with_same_nik(): void
    {
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-DEMO-002')->firstOrFail();
        $this->registrasi('bukan.pemilik@example.test', $anggota->nik);
        $pinjaman = Pinjaman::where('anggota_id', $anggota->id)->firstOrFail();

        $this->as($this->admin)->postJson(route('koperasi.pinjaman.kirimNotifikasi', $pinjaman))->assertStatus(422);
        Mail::assertNotSent(NotifikasiTagihanPinjamanMail::class);
    }

    // ------------------------------------------------------------------ F-02

    public function test_duplicate_installment_submission_is_recorded_once(): void
    {
        $pinjaman = $this->pinjamanAktifDemo();
        $dibayarAwal = (int) $pinjaman->jumlah_cicilan_dibayar;
        $jumlahAwal = PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count();
        $payload = fn (UploadedFile $bukti) => [
            'tanggal_pembayaran' => now()->toDateString(),
            'tipe' => 'cicilan',
            'cicilan_ke' => $dibayarAwal + 1,
            'bukti_transfer' => $bukti,
        ];

        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $pinjaman), $payload($this->png()))->assertSessionHas('success');
        // Kirim ulang identik (klik ganda / replay).
        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $pinjaman), $payload($this->png()))->assertSessionHas('error');
        // Nomor cicilan yang sama dengan bukti lain tetap ditolak.
        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $pinjaman), $payload($this->png('lain.png', 'mP8z8BQDwAEhQGAhKmMIQ')))
            ->assertSessionHas('error');

        $pinjaman->refresh();
        $this->assertSame($dibayarAwal + 1, (int) $pinjaman->jumlah_cicilan_dibayar);
        $this->assertSame($jumlahAwal + 1, PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count());
        $this->assertNotNull(PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->latest('id')->value('bukti_bayar'));
    }

    public function test_installment_without_proof_or_installment_number_is_rejected(): void
    {
        $pinjaman = $this->pinjamanAktifDemo();
        $jumlahAwal = PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count();

        $this->as($this->admin)->post(route('koperasi.pinjaman.bayar', $pinjaman), [
            'tanggal_pembayaran' => now()->toDateString(),
        ])->assertSessionHasErrors(['bukti_transfer', 'cicilan_ke']);

        $this->assertSame($jumlahAwal, PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count());
    }

    public function test_duplicate_admin_deposit_submission_is_recorded_once(): void
    {
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-DEMO-003')->firstOrFail();
        $payload = [
            'anggota_id' => $anggota->id,
            'jenis_simpanan' => 'Sukarela',
            'nominal' => 75000,
            'tanggal_transaksi' => now()->toDateString(),
            'status' => 'Aktif',
            'keterangan' => 'Setoran uji duplikat',
        ];

        $this->as($this->admin)->post(route('koperasi.simpanan.store'), $payload)->assertSessionMissing('error');
        $this->as($this->admin)->post(route('koperasi.simpanan.store'), $payload)->assertSessionHas('error');

        $this->assertSame(1, TransaksiSimpanan::where('anggota_id', $anggota->id)->where('keterangan', 'Setoran uji duplikat')->count());
    }

    // ------------------------------------------------------------------ F-03

    public function test_settlement_requires_proof_and_cannot_run_twice(): void
    {
        $pinjaman = $this->pinjamanAktifDemo();

        $this->as($this->petugasPelunasan)->post(route('koperasi.pelunasan.store', $pinjaman), [])
            ->assertSessionHasErrors('bukti_transfer');
        $this->assertNotSame('Lunas', $pinjaman->fresh()->status);

        $this->as($this->petugasPelunasan)->post(route('koperasi.pelunasan.store', $pinjaman), ['bukti_transfer' => $this->png('lunas.png')])
            ->assertSessionHas('success');
        $this->assertSame('Lunas', $pinjaman->fresh()->status);
        $this->assertNotNull(PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->latest('id')->value('bukti_bayar'));

        $jumlah = PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count();
        $this->as($this->petugasPelunasan)->post(route('koperasi.pelunasan.store', $pinjaman), ['bukti_transfer' => $this->png('lunas2.png', 'mP8z8BQDwAEhQGAhKmMIQ')])
            ->assertSessionHas('error');
        $this->assertSame($jumlah, PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count());
    }

    public function test_api_cannot_mark_unpaid_loan_lunas_or_reopen_final_status(): void
    {
        $pinjaman = $this->pinjamanAktifDemo();
        $sisa = (int) $pinjaman->sisa_pinjaman;
        $token = $this->tokenAdmin();
        $body = fn (string $status) => [
            'nominal_pinjaman' => $pinjaman->nominal_pinjaman,
            'tenor' => $pinjaman->tenor,
            'tanggal_pengajuan' => $pinjaman->tanggal_pengajuan->toDateString(),
            'status' => $status,
        ];

        $this->withToken($token)->putJson('/api/v1/pinjaman/' . $pinjaman->id, $body('Lunas'))->assertStatus(422);
        $this->withToken($token)->putJson('/api/v1/pinjaman/' . $pinjaman->id, $body('Dibatalkan'))->assertStatus(422);
        $this->withToken($token)->putJson('/api/v1/pinjaman/' . $pinjaman->id, $body('Pengajuan'))->assertStatus(422);

        $pinjaman->refresh();
        $this->assertContains($pinjaman->status, ['Aktif', 'Menunggak']);
        $this->assertSame($sisa, (int) $pinjaman->sisa_pinjaman);

        // Pinjaman yang sudah dicairkan tidak dapat dibatalkan lewat endpoint pembatalan.
        $this->withToken($token)->patchJson('/api/v1/pinjaman/' . $pinjaman->id . '/batalkan', ['alasan_pembatalan' => 'uji'])
            ->assertStatus(422);
    }

    public function test_api_activation_requires_approval_and_applies_configured_interest(): void
    {
        $pinjaman = Pinjaman::where('status', 'Pengajuan')->firstOrFail();
        $token = $this->tokenAdmin();
        $body = [
            'nominal_pinjaman' => $pinjaman->nominal_pinjaman,
            'tenor' => $pinjaman->tenor,
            'tanggal_pengajuan' => $pinjaman->tanggal_pengajuan->toDateString(),
            'status' => 'Aktif',
        ];

        $this->withToken($token)->putJson('/api/v1/pinjaman/' . $pinjaman->id, $body)->assertStatus(422);
        $this->assertSame('Pengajuan', $pinjaman->fresh()->status);

        $this->withToken($token)->postJson('/api/v1/pinjaman/' . $pinjaman->id . '/approval', ['status_persetujuan' => 'Disetujui'])->assertOk();
        $this->withToken($token)->putJson('/api/v1/pinjaman/' . $pinjaman->id, $body)->assertOk();

        $pinjaman->refresh();
        $kategori = $pinjaman->kategori_debitur ?: $pinjaman->anggota->kategoriBunga();
        $bunga = (int) round($pinjaman->nominal_pinjaman * (PengaturanBunga::persenUntuk($kategori) / 100) * $pinjaman->tenor);
        $this->assertSame('Aktif', $pinjaman->status);
        $this->assertSame((int) $pinjaman->nominal_pinjaman + $bunga, (int) $pinjaman->sisa_pinjaman);
        $this->assertSame(1, JurnalKeuangan::where('jenis', 'PENCAIRAN_PINJAMAN')->where('referensi_id', $pinjaman->id)->count());
    }

    public function test_api_installment_rejected_for_loan_that_is_not_active(): void
    {
        $pinjaman = Pinjaman::where('status', 'Pengajuan')->firstOrFail();
        $token = $this->tokenAdmin();

        $this->withToken($token)->postJson('/api/v1/pinjaman/' . $pinjaman->id . '/cicilan', [
            'tanggal_pembayaran' => now()->toDateString(),
            'nominal_pokok' => 100000,
            'metode_pembayaran' => 'Tunai',
        ])->assertStatus(422);

        $this->assertSame('Pengajuan', $pinjaman->fresh()->status);
        $this->assertSame(0, PembayaranCicilan::where('pinjaman_id', $pinjaman->id)->count());
    }

    public function test_custom_interest_at_approval_requires_reason_and_is_audited(): void
    {
        $pinjaman = Pinjaman::where('status', 'Pengajuan')->firstOrFail();
        $kategori = $pinjaman->kategori_debitur ?: $pinjaman->anggota->kategoriBunga();
        $persenKhusus = PengaturanBunga::persenUntuk($kategori) + 1;

        $this->as($this->admin)->post(route('koperasi.pinjaman.acc', $pinjaman), ['persen_bunga' => $persenKhusus])
            ->assertSessionHas('error');
        $this->assertSame('Pengajuan', $pinjaman->fresh()->status);

        $this->as($this->admin)->post(route('koperasi.pinjaman.acc', $pinjaman), [
            'persen_bunga' => $persenKhusus,
            'alasan_bunga' => 'Keputusan rapat pengurus no. 12',
        ])->assertSessionHas('success');
        $this->assertSame('Aktif', $pinjaman->fresh()->status);
        $this->assertTrue(ActivityLog::where('aktivitas', 'acc_pinjaman')->where('deskripsi', 'like', '%Keputusan rapat pengurus no. 12%')->exists());
    }

    // ------------------------------------------------------------------ F-06 & F-07

    public function test_recipient_templates_contain_only_synthetic_contacts(): void
    {
        $files = glob(resource_path('recipient-templates/*.xlsx'));
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $spreadsheet = IOFactory::load($file);
            $barisData = 0;
            foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                $barisData += max(0, $sheet->getHighestDataRow() - 1);
                foreach ($sheet->toArray(null, false, false, false) as $baris) {
                    foreach ($baris as $nilai) {
                        if (is_string($nilai) && str_contains($nilai, '@')) {
                            $this->assertStringEndsWith('@example.com', $nilai, basename($file) . ' memuat alamat email nyata');
                        }
                    }
                }
            }
            $this->assertLessThanOrEqual(10, $barisData, basename($file) . ' bukan lagi template berisi contoh singkat');
        }
    }

    public function test_security_headers_are_sent_on_web_and_api_responses(): void
    {
        foreach ([$this->get('/login'), $this->getJson('/api/v1/simpanan')] as $response) {
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $this->assertStringContainsString("frame-ancestors 'self'", (string) $response->headers->get('Content-Security-Policy'));
            $this->assertStringContainsString('microphone=(self)', (string) $response->headers->get('Permissions-Policy'));
        }
    }
}
