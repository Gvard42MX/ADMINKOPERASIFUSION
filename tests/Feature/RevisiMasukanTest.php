<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\Asset\Asset;
use App\Models\DiscussionChannel;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Log\MaintenanceLog;
use App\Models\User;
use App\Services\Report\MaintenanceNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class RevisiMasukanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    private function user(UserRole $role): User
    {
        return User::factory()->create(['role' => $role->value]);
    }

    public function test_only_superadmin_can_add_business_unit(): void
    {
        $this->actingAs($this->user(UserRole::ASSET_MANAGER))
            ->post(route('asset-units.store'), ['name' => 'SMP'])
            ->assertForbidden();

        $this->actingAs($this->user(UserRole::IT_SUPPORT))
            ->post(route('asset-units.store'), ['name' => 'SMP'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('asset_units', ['name' => 'SMP']);

        Asset::create([
            'id' => (string) Str::uuid(), 'category' => 'AC', 'account_code' => 'UJI-SMP-1',
            'unit' => 'SMP', 'location' => 'Ruang Uji',
        ]);

        $this->get(route('asset-management.index', ['unit' => 'SMP']))->assertOk()->assertSee('UJI-SMP-1');
        $this->get(route('dashboard.index'))->assertOk()->assertSee('SMP');
    }

    public function test_chat_group_is_limited_to_its_roles_and_superadmin(): void
    {
        $this->actingAs($this->user(UserRole::SYSTEM_MANAGEMENT))
            ->post(route('discussion.channels.store'), ['name' => 'Tim Koperasi', 'roles' => [UserRole::ADMIN_KOPERASI->value]])
            ->assertSessionHasNoErrors();

        $channel = DiscussionChannel::where('name', 'Tim Koperasi')->firstOrFail();
        $url = route('discussion.messages', ['channel_id' => $channel->id]);

        $this->get(route('discussion.index', ['channel' => $channel->id]))->assertOk()->assertSee('Tim Koperasi');
        $this->actingAs($this->user(UserRole::ADMIN_KOPERASI))->getJson($url)->assertOk();
        $this->actingAs($this->user(UserRole::FINANCE))->getJson($url)->assertForbidden();
        $this->actingAs($this->user(UserRole::FINANCE))
            ->postJson(route('discussion.messages.store'), ['channel_id' => $channel->id, 'message' => 'halo'])
            ->assertForbidden();
        $this->actingAs($this->user(UserRole::ADMIN_KOPERASI))
            ->post(route('discussion.channels.store'), ['name' => 'Lain'])
            ->assertForbidden();
    }

    public function test_loan_rate_follows_member_verification(): void
    {
        $admin = $this->user(UserRole::IT_SUPPORT);
        $anggota = AnggotaKoperasi::create(['id_anggota' => 'UJI-1', 'nama' => 'Warga', 'tanggal_join' => '2026-01-02']);
        $loan = [
            'anggota_id' => $anggota->id, 'nominal_pinjaman' => 100000, 'tenor' => 2,
            'kategori_debitur' => 'Pegawai', 'tanggal_pengajuan' => '2026-12-10',
            'metode_pencairan' => 'DANA', 'nomor_akun_pencairan' => '081234567890',
        ];

        $this->actingAs($admin)->post(route('koperasi.pinjaman.store'), $loan)->assertSessionHasNoErrors();
        $this->assertSame('Umum', Pinjaman::where('anggota_id', $anggota->id)->latest('id')->value('kategori_debitur'));

        $this->post(route('koperasi.anggota.verifikasi', $anggota))->assertRedirect();
        $anggota->refresh();
        $this->assertTrue($anggota->isAnggota());
        $this->assertSame(sprintf('KPJ-2026-%04d', $anggota->id), $anggota->kode_anggota);
        $this->assertSame('Pegawai', $anggota->kategoriBunga());

        $this->get(route('koperasi.anggota.index'))->assertOk()->assertSee($anggota->kode_anggota);

        $this->delete(route('koperasi.anggota.batalkan-verifikasi', $anggota))->assertRedirect();
        $this->assertSame('Umum', $anggota->refresh()->kategoriBunga());
    }

    public function test_service_history_shows_worker_including_unapproved_reports(): void
    {
        $asset = Asset::create([
            'id' => (string) Str::uuid(), 'category' => 'AC', 'account_code' => 'UJI-AC-1',
            'unit' => 'TK', 'location' => 'Ruang Uji',
        ]);
        $log = MaintenanceLog::create([
            'asset_id' => $asset->id, 'worker_name' => 'Teknisi Uji', 'date' => '2026-12-01',
            'issue_description' => 'Bocor', 'working_description' => 'Ganti pipa', 'pic' => 'PIC Uji',
            'cost' => 1000, 'status' => 'Pending',
        ]);
        DB::table('maintenance_documentations')->insert([
            'id' => (string) Str::uuid(), 'maintenance_log_id' => $log->id,
            'document_path' => 'maintenance-documentation/uji.jpg',
        ]);

        $this->actingAs($this->user(UserRole::IT_SUPPORT))
            ->get(route('asset-management.history', $asset->id))
            ->assertOk()
            ->assertSee('Teknisi Uji')
            ->assertSee('maintenance-documentation/uji.jpg');
    }

    public function test_dashboard_has_live_chart_data(): void
    {
        $this->actingAs($this->user(UserRole::IT_SUPPORT));

        Asset::create([
            'id' => (string) Str::uuid(), 'category' => 'AC', 'account_code' => 'UJI-AC-9',
            'unit' => 'SD', 'location' => 'Ruang Uji',
        ]);

        $this->get(route('dashboard.index'))->assertOk()
            ->assertSee('chart-asset-unit', false)
            ->assertSee('chart-koperasi-posisi', false);

        $this->getJson(route('dashboard.chart-data'))->assertOk()
            ->assertJsonPath('assetChart.labels', ['TK', 'SD', 'Yayasan'])
            ->assertJsonPath('assetChart.values', [0, 1, 0])
            ->assertJsonCount(6, 'maintenanceChart.total');

        $this->get(route('asset-management.ac.index'))->assertOk()->assertSee('Unit Bisnis');

        $this->get(route('dashboard.index'))->assertDontSee('saldo-value" data-', false);
        $this->get('/asset-management?unit%5Bvalue%5D=SD&unit%5Bname%5D=SD')->assertOk()->assertSee('UJI-AC-9');
    }

    public function test_superadmin_can_change_master_maintenance_email(): void
    {
        $this->actingAs($this->user(UserRole::ADMIN))
            ->postJson(route('dashboard.maintenance-notification-recipients.master'), ['email' => 'baru@example.com'])
            ->assertForbidden();

        $this->actingAs($this->user(UserRole::IT_SUPPORT))
            ->postJson(route('dashboard.maintenance-notification-recipients.master'), ['email' => 'baru@example.com'])
            ->assertOk()
            ->assertJsonPath('data.master', 'baru@example.com');

        $this->assertSame('baru@example.com', app(MaintenanceNotificationService::class)->getMasterRecipient());
        $this->get(route('dashboard.index'))->assertOk()->assertSee('maintenance-master-form', false);
    }
}
