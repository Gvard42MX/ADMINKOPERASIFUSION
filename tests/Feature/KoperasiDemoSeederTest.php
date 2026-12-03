<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KoperasiDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(KoperasiDemoSeeder::class);
        $counts = $this->counts();

        $this->seed(KoperasiDemoSeeder::class);

        $this->assertSame($counts, $this->counts());
        $this->assertSame(4, $counts['users']);
        $this->assertSame(3, $counts['anggota_koperasi']);
        $this->assertSame(12, $counts['transaksi_simpanan']);
        $this->assertSame(2, $counts['pinjaman']);
        $this->assertSame(3, $counts['transaksi_kas_usaha']);
    }

    public function test_each_demo_account_can_login_and_open_its_pages(): void
    {
        $this->seed(KoperasiDemoSeeder::class);

        $pages = [
            'admin.koperasi@ypik.local' => [
                'koperasi.dashboard', 'koperasi.anggota.index', 'koperasi.simpanan.index', 'koperasi.pinjaman.index',
                'koperasi.pelunasan.index', 'koperasi.kas-usaha.index', 'koperasi.laporan.index',
                'koperasi.pengaturan-bunga.index', 'koperasi.surat-ketentuan.index', 'koperasi.verifikasi.index',
                'koperasi.activity-logs.index', 'koperasi.profile.show',
            ],
            'admin.pelunasan@ypik.local' => ['koperasi.pelunasan.index'],
            'pengawas.koperasi@ypik.local' => [
                'koperasi.pengawas.dashboard', 'koperasi.pengawas.laporan', 'koperasi.pengawas.laporan.simpanan',
                'koperasi.pengawas.laporan.pinjaman', 'koperasi.pengawas.laporan.kas-usaha',
            ],
            'anggota.koperasi@ypik.local' => [
                'koperasi.member.dashboard', 'koperasi.member.simpanan', 'koperasi.member.pinjaman',
                'koperasi.member.riwayat', 'koperasi.member.profil', 'koperasi.member.surat-ketentuan',
            ],
        ];

        foreach ($pages as $email => $routes) {
            $this->app['auth']->forgetGuards();
            $this->flushSession();

            $this->withSession(['captcha_code' => 'ABCDE'])
                ->post(route('login'), [
                    'email' => $email,
                    'password' => env('KOPERASI_DEMO_PASSWORD'),
                    'captcha' => 'ABCDE',
                ])
                ->assertRedirect(route($routes[0]));

            $this->assertAuthenticatedAs(User::where('email', $email)->first());

            foreach ($routes as $routeName) {
                $this->get(route($routeName))->assertOk();
            }
        }
    }

    public function test_demo_member_sees_own_loan(): void
    {
        $this->seed(KoperasiDemoSeeder::class);

        $this->actingAs(User::where('email', 'anggota.koperasi@ypik.local')->first())
            ->get(route('koperasi.member.pinjaman'))
            ->assertOk()
            ->assertSee('2.000.000');
    }

    public function test_koperasi_pages_render_their_scripts_and_modals(): void
    {
        $this->seed(KoperasiDemoSeeder::class);
        $admin = User::where('email', 'admin.koperasi@ypik.local')->first();

        // Script halaman (sebelumnya @section('scripts') tidak tercetak oleh layout).
        $this->actingAs($admin)->get(route('koperasi.pinjaman.index'))
            ->assertOk()
            ->assertSee('const originalLoans', false)
            ->assertSee('Tambah Pengajuan Pinjaman'); // modal dari @push('modals')

        $this->actingAs($admin)->get(route('koperasi.dashboard'))
            ->assertOk()
            ->assertSee('new Chart(ctx', false);
    }

    public function test_koperasi_figures_come_from_real_data_only(): void
    {
        $this->seed(KoperasiDemoSeeder::class);
        $admin = User::where('email', 'admin.koperasi@ypik.local')->first();

        // Kas usaha demo: 750.000 + 300.000 - 400.000 = 650.000 (tanpa offset statis).
        $this->actingAs($admin)->get(route('koperasi.kas-usaha.index'))
            ->assertOk()
            ->assertViewHas('saldoKas', 650000)
            ->assertViewHas('totalPenerimaan', 1050000);

        $this->actingAs($admin)->get(route('koperasi.dashboard'))
            ->assertOk()
            ->assertDontSee('Rp 458,3 Juta')
            ->assertDontSee('1800000000');

        $this->actingAs(User::where('email', 'anggota.koperasi@ypik.local')->first())
            ->get(route('koperasi.member.dashboard'))
            ->assertOk()
            ->assertViewHas('sisaPinjaman', 1750000);
    }

    private function counts(): array
    {
        return [
            'users' => User::where('email', 'like', '%koperasi@ypik.local')->orWhere('email', 'admin.pelunasan@ypik.local')->count(),
            'anggota_koperasi' => DB::table('anggota_koperasi')->count(),
            'transaksi_simpanan' => DB::table('transaksi_simpanan')->count(),
            'pinjaman' => DB::table('pinjaman')->count(),
            'transaksi_kas_usaha' => DB::table('transaksi_kas_usaha')->count(),
        ];
    }
}
