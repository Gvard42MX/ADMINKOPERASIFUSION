<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Memastikan pembatasan akses dilakukan di backend (bukan hanya menyembunyikan menu)
 * untuk setiap role, termasuk integrasi Koperasi dan akses Superadmin ke Aset AC.
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private const ROUTES = [
        'dashboard.index',
        'system-management.index',
        'asset-management.ac.index',
        'finance.report.index',
        'admin.blast.index',
        'koperasi.dashboard',
        'koperasi.anggota.index',
        'koperasi.pelunasan.index',
        'koperasi.pengawas.dashboard',
        'koperasi.member.dashboard',
    ];

    /**
     * Route yang BOLEH diakses tiap role. Route lain di ROUTES wajib 403.
     */
    public static function roleMatrix(): array
    {
        return [
            'Sistem Management' => [UserRole::SYSTEM_MANAGEMENT, self::ROUTES],
            'IT Support' => [UserRole::IT_SUPPORT, array_values(array_diff(self::ROUTES, ['system-management.index']))],
            'Admin' => [UserRole::ADMIN, ['dashboard.index', 'admin.blast.index']],
            'User' => [UserRole::USER, ['dashboard.index']],
            'Finance' => [UserRole::FINANCE, ['dashboard.index', 'asset-management.ac.index', 'finance.report.index']],
            'Asset Manager' => [UserRole::ASSET_MANAGER, ['dashboard.index', 'asset-management.ac.index']],
            'Pembina' => [UserRole::PEMBINA, [
                'dashboard.index', 'asset-management.ac.index', 'finance.report.index', 'admin.blast.index',
                'koperasi.dashboard', 'koperasi.anggota.index', 'koperasi.pengawas.dashboard',
            ]],
            'Admin Koperasi' => [UserRole::ADMIN_KOPERASI, ['koperasi.dashboard', 'koperasi.anggota.index', 'koperasi.pelunasan.index']],
            'Admin Pelunasan' => [UserRole::ADMIN_PELUNASAN, ['koperasi.pelunasan.index']],
            'Pengawas Koperasi' => [UserRole::PENGAWAS_KOPERASI, ['koperasi.pengawas.dashboard']],
            'Anggota Koperasi' => [UserRole::ANGGOTA_KOPERASI, ['koperasi.member.dashboard']],
        ];
    }

    #[DataProvider('roleMatrix')]
    public function test_role_only_reaches_permitted_routes(UserRole $role, array $allowed): void
    {
        $user = $this->makeUser($role);

        foreach (self::ROUTES as $routeName) {
            $status = $this->actingAs($user)->get(route($routeName))->getStatusCode();

            if (in_array($routeName, $allowed, true)) {
                $this->assertNotContains($status, [401, 403], "{$role->value} seharusnya BOLEH membuka {$routeName} (status {$status}).");
                $this->assertLessThan(500, $status, "{$role->value} membuka {$routeName} menghasilkan server error {$status}.");
            } else {
                $this->assertSame(403, $status, "{$role->value} seharusnya DITOLAK di {$routeName} (status {$status}).");
            }
        }
    }

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        foreach (self::ROUTES as $routeName) {
            // Area Sistem Management memiliki halaman login khusus.
            $loginRoute = $routeName === 'system-management.index' ? 'system-management.login' : 'login';

            $this->get(route($routeName))->assertRedirect(route($loginRoute));
        }
    }

    public function test_superadmin_sees_aset_ac_link_in_koperasi_menu_but_admin_koperasi_does_not(): void
    {
        $acUrl = route('asset-management.ac.index');

        $this->actingAs($this->makeUser(UserRole::IT_SUPPORT))
            ->get(route('koperasi.dashboard'))
            ->assertOk()
            ->assertSee($acUrl, false);

        $this->actingAs($this->makeUser(UserRole::ADMIN_KOPERASI))
            ->get(route('koperasi.dashboard'))
            ->assertOk()
            ->assertDontSee($acUrl, false);
    }

    public function test_dashboard_only_renders_finance_charts(): void
    {
        $html = $this->actingAs($this->makeUser(UserRole::IT_SUPPORT))
            ->get(route('dashboard.index'))
            ->assertOk()
            ->getContent();

        preg_match_all('/<canvas\b[^>]*\bid="([^"]+)"/i', $html, $matches);

        // Superadmin melihat unit bisnis Koperasi (arus dana) + grafik Finance; grafik pengiriman pesan tidak boleh tampil lagi.
        $this->assertSame(['chart-asset-unit', 'chart-maintenance', 'chart-koperasi', 'chart-koperasi-posisi', 'chart-koperasi-anggota', 'chart-koperasi-kas', 'chart-koperasi-menunggu', 'chart-income', 'chart-expense'], $matches[1], 'Grafik pengiriman pesan tidak boleh tampil lagi.');
    }

    public function test_login_redirects_koperasi_admin_to_koperasi_dashboard(): void
    {
        $user = $this->makeUser(UserRole::ADMIN_KOPERASI);

        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => 'password', 'captcha' => 'abcde'])
            ->assertRedirect(route('koperasi.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password_or_wrong_captcha(): void
    {
        $user = $this->makeUser(UserRole::ADMIN_KOPERASI);

        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => 'salah', 'captcha' => 'ABCDE'])
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => 'password', 'captcha' => 'XXXXX'])
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_unverified_user_cannot_login(): void
    {
        $user = $this->makeUser(UserRole::ANGGOTA_KOPERASI, ['email_verified_at' => null]);

        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => 'password', 'captcha' => 'ABCDE'])
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_system_management_cannot_use_regular_login(): void
    {
        $user = $this->makeUser(UserRole::SYSTEM_MANAGEMENT);

        $this->withSession(['captcha_code' => 'ABCDE'])
            ->post(route('login'), ['email' => $user->email, 'password' => 'password', 'captcha' => 'ABCDE'])
            ->assertRedirect(route('system-management.login'));

        $this->assertGuest();
    }

    public function test_member_cannot_access_another_members_loan(): void
    {
        $owner = $this->makeUser(UserRole::ANGGOTA_KOPERASI);
        $other = $this->makeUser(UserRole::ANGGOTA_KOPERASI);

        $ownerAnggotaId = DB::table('anggota_koperasi')->insertGetId([
            'user_id' => $owner->id, 'nama' => 'Pemilik', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('anggota_koperasi')->insert([
            'user_id' => $other->id, 'nama' => 'Lain', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $pinjamanId = DB::table('pinjaman')->insertGetId([
            'anggota_id' => $ownerAnggotaId,
            'nominal_pinjaman' => 1000000,
            'tenor' => 10,
            'sisa_pinjaman' => 1000000,
            'tanggal_pengajuan' => now()->toDateString(),
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($other)
            ->get(route('koperasi.pinjaman.bukti-transfer', $pinjamanId))
            ->assertForbidden();

        $this->actingAs($other)
            ->post(route('koperasi.member.pinjaman.bayar', $pinjamanId), ['tanggal_pembayaran' => now()->toDateString()])
            ->assertForbidden();
    }

    private function makeUser(UserRole $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => $role->value], $attributes));
    }
}
