<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Mail\Koperasi\OtpMail;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\OtpVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class KoperasiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(UserRole $role, array $overrides = []): User
    {
        return User::create(array_merge([
            'id' => (string) Str::uuid(),
            'name' => 'Test ' . $role->value,
            'nama_lengkap' => 'Test ' . $role->value,
            'email' => strtolower(Str::random(8)) . '@example.test',
            'password' => Hash::make('Password123!'),
            'role' => $role->value,
            'email_verified_at' => now(),
        ], $overrides));
    }

    public function test_login_requires_valid_captcha_and_redirects_by_role(): void
    {
        $adminKoperasi = $this->makeUser(UserRole::ADMIN_KOPERASI);

        // Wrong captcha fails
        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post('/login', [
                'email' => $adminKoperasi->email,
                'password' => 'Password123!',
                'captcha' => 'WRONG',
            ])
            ->assertSessionHasErrors('captcha');

        $this->assertGuest();

        // Correct captcha succeeds and redirects Admin Koperasi to koperasi.dashboard
        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post('/login', [
                'email' => $adminKoperasi->email,
                'password' => 'Password123!',
                'captcha' => 'ABCDE',
            ])
            ->assertRedirect(route('koperasi.dashboard'));

        $this->assertAuthenticatedAs($adminKoperasi);
    }

    public function test_registration_sends_otp_and_verification_activates_anggota_koperasi(): void
    {
        Mail::fake();

        $response = $this->withSession(['captcha_code' => 'XY234'])
            ->post('/register', [
                'nama_lengkap' => 'Budi Santoso',
                'nik' => '3201012345678901',
                'email' => 'budi.koperasi@example.test',
                'alamat' => 'Jl. Melati No. 12 Jakarta Timur',
                'no_hp' => '081234567890',
                'password' => 'SecretPass123',
                'captcha' => 'XY234',
            ]);

        $response->assertRedirect(route('register.verify'));

        $capturedOtp = null;
        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$capturedOtp) {
            $capturedOtp = $mail->otp;
            return $mail->hasTo('budi.koperasi@example.test') && strlen($mail->otp) === 6;
        });

        $this->assertNotNull($capturedOtp);

        $user = User::where('email', 'budi.koperasi@example.test')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);
        $this->assertSame(UserRole::ANGGOTA_KOPERASI->value, $user->role);

        // Verify OTP
        $verifyResponse = $this->withSession(['register_email' => 'budi.koperasi@example.test'])
            ->post('/register/verify', [
                'otp' => $capturedOtp,
            ]);

        $verifyResponse->assertRedirect(route('login'));

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseHas('anggota_koperasi', [
            'user_id' => $user->id,
            'nik' => '3201012345678901',
        ]);
        $this->assertSame(0, OtpVerification::where('email', 'budi.koperasi@example.test')->count());
    }

    public function test_registration_rolls_back_user_if_otp_mail_throws(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP connection failed'));

        $response = $this->withSession(['captcha_code' => 'KLMN2'])
            ->post('/register', [
                'nama_lengkap' => 'Siti Aminah',
                'nik' => '3201012345678999',
                'email' => 'siti.gagal@example.test',
                'alamat' => 'Jl. Anggrek No. 45 Jakarta Selatan',
                'no_hp' => '081298765432',
                'password' => 'SecretPass123',
                'captcha' => 'KLMN2',
            ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'siti.gagal@example.test']);
    }

    public function test_resend_register_otp_respects_60_second_cooldown(): void
    {
        Mail::fake();

        User::create([
            'name' => 'Andi Pending',
            'nama_lengkap' => 'Andi Pending',
            'nik' => '3201012345678111',
            'email' => 'andi.pending@example.test',
            'alamat' => 'Jl. Melati No. 1 Jakarta',
            'no_hp' => '081211112222',
            'password' => Hash::make('SecretPass123'),
            'email_verified_at' => null,
            'role' => UserRole::ANGGOTA_KOPERASI->value,
        ]);

        // Baru dikirim 10 detik lalu -> harus ditolak.
        $this->withSession([
            'register_email' => 'andi.pending@example.test',
            'register_otp_sent_at' => now()->subSeconds(10),
        ])->post('/register/resend')->assertSessionHas('error');
        Mail::assertNothingSent();

        // Sudah lewat 2 menit -> OTP baru harus terkirim.
        $this->withSession([
            'register_email' => 'andi.pending@example.test',
            'register_otp_sent_at' => now()->subSeconds(120),
        ])->post('/register/resend')->assertSessionHas('success');
        Mail::assertSent(OtpMail::class, 1);
        $this->assertSame(1, OtpVerification::where('email', 'andi.pending@example.test')->count());
    }

    public function test_superadmin_can_access_aset_ac_and_koperasi_without_conflict(): void
    {
        foreach ([UserRole::IT_SUPPORT, UserRole::SYSTEM_MANAGEMENT] as $superRole) {
            $superadmin = $this->makeUser($superRole);

            $this->actingAs($superadmin)
                ->get(route('asset-management.ac.index'))
                ->assertStatus(200);

            $this->actingAs($superadmin)
                ->get(route('koperasi.dashboard'))
                ->assertStatus(200);
        }
    }

    public function test_role_isolation_blocks_unauthorized_modules(): void
    {
        $adminKoperasi = $this->makeUser(UserRole::ADMIN_KOPERASI);
        $anggotaKoperasi = $this->makeUser(UserRole::ANGGOTA_KOPERASI);
        $regularUser = $this->makeUser(UserRole::USER);

        // Admin Koperasi can access Koperasi, blocked from SO internal modules
        $this->actingAs($adminKoperasi)->get(route('koperasi.dashboard'))->assertStatus(200);
        $this->actingAs($adminKoperasi)->get(route('asset-management.ac.index'))->assertStatus(403);
        $this->actingAs($adminKoperasi)->get(route('finance.dashboard'))->assertStatus(403);
        $this->actingAs($adminKoperasi)->get(route('user-database.index'))->assertStatus(403);
        $this->actingAs($adminKoperasi)->get(route('system-management.index'))->assertStatus(403);

        // Anggota Koperasi blocked from internal SO dashboard, discussion, admin koperasi, system management
        $this->actingAs($anggotaKoperasi)->get(route('dashboard.index'))->assertStatus(403);
        $this->actingAs($anggotaKoperasi)->get(route('discussion.index'))->assertStatus(403);
        $this->actingAs($anggotaKoperasi)->get(route('koperasi.dashboard'))->assertStatus(403);
        $this->actingAs($anggotaKoperasi)->get(route('system-management.index'))->assertStatus(403);

        // Regular User blocked from system management and koperasi dashboard
        $this->actingAs($regularUser)->get(route('system-management.index'))->assertStatus(403);
        $this->actingAs($regularUser)->get(route('koperasi.dashboard'))->assertStatus(403);
    }

    public function test_dashboard_removed_message_delivery_charts_while_keeping_blast_module(): void
    {
        $superadmin = $this->makeUser(UserRole::SYSTEM_MANAGEMENT);

        $dashboardHtml = $this->actingAs($superadmin)
            ->get(route('dashboard.index'))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringNotContainsString('chart-email', $dashboardHtml);
        $this->assertStringNotContainsString('chart-wa', $dashboardHtml);
        $this->assertStringNotContainsString('Grafik Pengiriman Pesan', $dashboardHtml);

        $chartJson = $this->actingAs($superadmin)
            ->getJson(route('dashboard.chart-data'))
            ->assertStatus(200)
            ->json();

        $this->assertArrayNotHasKey('waChart', $chartJson);
        $this->assertArrayNotHasKey('emailChart', $chartJson);

        // Blast module remains intact
        $this->actingAs($superadmin)
            ->get(route('admin.blast.index'))
            ->assertStatus(200);
    }

    public function test_non_system_management_cannot_escalate_privileges_via_user_management(): void
    {
        $itSupport = $this->makeUser(UserRole::IT_SUPPORT);

        $this->actingAs($itSupport)
            ->post(route('user-database.store'), [
                'name' => 'Escalated Admin',
                'email' => 'escalated@example.test',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'role' => UserRole::SYSTEM_MANAGEMENT->value,
            ])
            ->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'escalated@example.test']);
    }

    public function test_koperasi_anggota_store_validates_nik_and_non_negative_simpanan_pokok(): void
    {
        $adminKoperasi = $this->makeUser(UserRole::ADMIN_KOPERASI);

        $this->actingAs($adminKoperasi)
            ->post(route('koperasi.anggota.store'), [
                'nama' => 'Anggota Invalid',
                'nik' => '123',
                'simpanan_pokok' => -5000,
            ])
            ->assertSessionHasErrors(['nik', 'simpanan_pokok']);

        $this->actingAs($adminKoperasi)
            ->post(route('koperasi.anggota.store'), [
                'id_anggota' => 'AGT-901',
                'nama' => 'Anggota Valid',
                'nik' => '3201012345678988',
                'no_hp' => '08123456789',
                'tanggal_join' => '2026-12-01',
                'simpanan_pokok' => 100000,
            ])
            ->assertRedirect(route('koperasi.anggota.index'));

        $this->assertDatabaseHas('anggota_koperasi', [
            'nama' => 'Anggota Valid',
            'nik' => '3201012345678988',
            'simpanan_pokok' => 100000,
        ]);
    }

    public function test_koperasi_api_token_and_protected_endpoints(): void
    {
        $adminKoperasi = $this->makeUser(UserRole::ADMIN_KOPERASI);

        // Unauthenticated API access rejected
        $this->getJson('/api/v1/simpanan')->assertStatus(401);

        $tokenResponse = $this->postJson('/api/v1/tokens', [
            'email' => $adminKoperasi->email,
            'password' => 'Password123!',
            'name' => 'phpunit',
        ])->assertStatus(201);

        $token = $tokenResponse->json('data.token');
        $this->assertNotEmpty($token);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/simpanan')
            ->assertStatus(200);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/pinjaman')
            ->assertStatus(200);
    }

    public function test_koperasi_laporan_view_renders_safely_and_kirim_email_is_audited(): void
    {
        Mail::fake();

        $adminKoperasi = $this->makeUser(UserRole::ADMIN_KOPERASI);

        $html = $this->actingAs($adminKoperasi)
            ->get(route('koperasi.laporan.index'))
            ->assertStatus(200)
            ->getContent();

        $this->assertStringNotContainsString('{!! json_encode', $html);

        $pdfFile = \Illuminate\Http\UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf');

        $this->actingAs($adminKoperasi)
            ->postJson(route('koperasi.laporan.kirim-email'), [
                'email' => 'penerima@example.test',
                'pdf' => $pdfFile,
                'periode' => 'Desember 2026',
                'filename' => 'custom-report.exe',
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('activity_logs', [
            'aktivitas' => 'kirim_email_laporan',
            'user_id' => $adminKoperasi->id,
        ]);
    }
}
