<?php

namespace Tests\Feature;

use App\Enums\User\UserRole;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\SuratKetentuanPinjaman;
use App\Models\User;
use Database\Seeders\KoperasiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Alur tulis utama koperasi dari sisi admin dan anggota.
 */
class KoperasiWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Storage::fake('local');
        $this->seed(KoperasiDemoSeeder::class);
        $this->admin = User::where('email', 'admin.koperasi@ypik.local')->firstOrFail();
    }

    private function asAdmin(): static
    {
        $this->app['auth']->forgetGuards();

        return $this->actingAs($this->admin);
    }

    private function assertOk($response): void
    {
        $response->assertSessionHasNoErrors();
        $response->assertSessionMissing('error');
        $this->assertLessThan(400, $response->getStatusCode());
    }

    private function pdf(string $name = 'dokumen.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
    }

    private function png(string $name = 'bukti.png'): UploadedFile
    {
        // PNG 1x1 valid, tidak butuh ekstensi GD.
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    public function test_admin_manages_anggota_simpanan_and_kas_usaha(): void
    {
        // Anggota: tambah, ubah, hapus
        $this->assertOk($this->asAdmin()->post(route('koperasi.anggota.store'), [
            'id_anggota' => 'AGT-900',
            'nama' => 'Tes Workflow',
            'nik' => '3201019999999901',
            'no_hp' => '081234560000',
            'tanggal_join' => now()->toDateString(),
            'simpanan_pokok' => 100000,
        ]));
        $anggota = AnggotaKoperasi::where('id_anggota', 'AGT-900')->firstOrFail();

        $this->assertOk($this->asAdmin()->put(route('koperasi.anggota.update', $anggota), [
            'id_anggota' => 'AGT-900',
            'nama' => 'Tes Workflow Ubah',
            'nik' => '3201019999999901',
            'no_hp' => '081234560001',
            'tanggal_join' => now()->toDateString(),
            'simpanan_pokok' => 100000,
            'simpanan_wajib' => 0,
            'simpanan_sukarela' => 0,
        ]));
        $this->assertSame('Tes Workflow Ubah', $anggota->fresh()->nama);

        // Simpanan: tambah & ubah
        $this->assertOk($this->asAdmin()->post(route('koperasi.simpanan.store'), [
            'anggota_id' => $anggota->id,
            'jenis_simpanan' => 'Wajib',
            'nominal' => 50000,
            'tanggal_transaksi' => now()->toDateString(),
            'status' => 'Aktif',
            'keterangan' => 'Setoran wajib tes',
        ]));
        $trx = DB::table('transaksi_simpanan')->where('anggota_id', $anggota->id)->where('jenis_simpanan', 'Wajib')->first();
        $this->assertNotNull($trx);

        $this->assertOk($this->asAdmin()->put(route('koperasi.simpanan.update', $trx->id), [
            'nominal' => 75000,
            'tanggal_transaksi' => now()->toDateString(),
            'status' => 'Aktif',
            'keterangan' => 'Koreksi',
        ]));
        $this->assertEquals(75000, DB::table('transaksi_simpanan')->where('id', $trx->id)->value('nominal'));

        // Kas usaha: tambah, ubah, hapus
        $this->assertOk($this->asAdmin()->post(route('koperasi.kas-usaha.store'), [
            'tanggal' => now()->toDateString(),
            'jenis_transaksi' => 'PENERIMAAN',
            'keterangan' => 'Penjualan tes',
            'nominal' => 250000,
        ]));
        $kasId = DB::table('transaksi_kas_usaha')->where('keterangan', 'Penjualan tes')->value('id');
        $this->assertNotNull($kasId);

        $this->assertOk($this->asAdmin()->put(route('koperasi.kas-usaha.update', $kasId), [
            'tanggal' => now()->toDateString(),
            'jenis_transaksi' => 'PENGELUARAN',
            'keterangan' => 'Belanja tes',
            'nominal' => 100000,
        ]));
        $this->assertOk($this->asAdmin()->delete(route('koperasi.kas-usaha.destroy', $kasId)));

        // Pengaturan bunga
        $pengaturanId = DB::table('pengaturan_bunga')->orderBy('id')->value('id');
        $this->assertOk($this->asAdmin()->put(route('koperasi.pengaturan-bunga.update', $pengaturanId), [
            'persen_bunga' => 1.5,
            'limit_nominal' => 20000000,
            'denda_persen' => 1,
        ]));

        // Anggota yang masih punya saldo simpanan tidak boleh dihapus (cascade akan menghapus datanya)
        $this->asAdmin()->delete(route('koperasi.anggota.destroy', $anggota))->assertSessionHas('error');
        $this->assertNotNull($anggota->fresh());

        // Anggota tanpa saldo & tanpa pinjaman boleh dihapus
        $kosong = AnggotaKoperasi::create([
            'id_anggota' => 'AGT-903', 'nama' => 'Tanpa Saldo', 'no_hp' => '0812999', 'tanggal_join' => now()->toDateString(),
            'simpanan_pokok' => 0, 'simpanan_wajib' => 0, 'simpanan_sukarela' => 0, 'total_saldo' => 0,
        ]);
        $this->assertOk($this->asAdmin()->delete(route('koperasi.anggota.destroy', $kosong)));
        $this->assertNull($kosong->fresh());
    }

    public function test_full_loan_lifecycle_from_member_request_to_pelunasan(): void
    {
        // Admin unggah & aktifkan surat ketentuan
        $this->assertOk($this->asAdmin()->post(route('koperasi.surat-ketentuan.store'), [
            'judul' => 'Ketentuan Pinjaman 2026',
            'dokumen' => $this->pdf(),
        ]));
        $surat = SuratKetentuanPinjaman::latest('id')->firstOrFail();
        if (!$surat->is_aktif) {
            $this->assertOk($this->asAdmin()->post(route('koperasi.surat-ketentuan.aktifkan', $surat)));
        }

        // Anggota baru tanpa utang
        $memberUser = User::create([
            'name' => 'Rina Workflow', 'nama_lengkap' => 'Rina Workflow',
            'nik' => '3201018888888801', 'email' => 'rina.workflow@example.test',
            'alamat' => 'Jl. Kenanga No. 9 Jakarta', 'no_hp' => '081277778888',
            'password' => Hash::make('SecretPass123'), 'email_verified_at' => now(),
            'role' => UserRole::ANGGOTA_KOPERASI->value,
        ]);
        $anggota = AnggotaKoperasi::create([
            'user_id' => $memberUser->id, 'id_anggota' => 'AGT-901', 'nama' => 'Rina Workflow',
            'nik' => '3201018888888801', 'no_hp' => '081277778888', 'tanggal_join' => now()->toDateString(),
            'simpanan_pokok' => 0, 'simpanan_wajib' => 0, 'simpanan_sukarela' => 0, 'total_saldo' => 0,
        ]);
        $asMember = function () use ($memberUser) {
            $this->app['auth']->forgetGuards();

            return $this->actingAs($memberUser);
        };

        // Anggota: setujui surat, setor simpanan, kirim verifikasi identitas, ajukan pinjaman
        $this->assertOk($asMember()->post(route('koperasi.member.surat-ketentuan.setujui'), ['konfirmasi' => '1']));
        $this->assertOk($asMember()->post(route('koperasi.member.simpanan.store'), [
            'jenis_simpanan' => 'Sukarela', 'nominal' => 20000, 'tanggal_transaksi' => now()->toDateString(),
            'bukti_transfer' => $this->png('setoran.png'),
        ]));
        // Setoran belum menambah saldo sebelum diverifikasi admin
        $this->assertSame(0, (int) $anggota->fresh()->total_saldo);
        $this->assertSame(0, \App\Models\Koperasi\TransaksiSimpanan::where('anggota_id', $anggota->id)->count());
        $this->assertSame(1, \App\Models\Koperasi\TransaksiSimpanan::termasukMenunggu()->where('anggota_id', $anggota->id)->count());
        $asMember()->get(route('koperasi.member.simpanan'))->assertOk()->assertSee('Menunggu Verifikasi');
        $this->assertOk($asMember()->post(route('koperasi.member.profil.verifikasi'), [
            'jenis' => PengajuanVerifikasi::JENIS_IDENTITAS, 'bukti' => $this->png('ktp.png'),
        ]));
        $this->assertOk($asMember()->put(route('koperasi.profile.update'), [
            'no_hp' => '081277779999', 'alamat' => 'Jl. Kenanga No. 10 Jakarta',
        ]));

        $this->assertOk($asMember()->post(route('koperasi.member.pinjaman.store'), [
            'nominal_pinjaman' => '1.000.000', 'tenor' => 2,
            'metode_pencairan' => 'GoPay', 'nomor_akun_pencairan' => '081277778888',
        ]));
        $pinjaman = Pinjaman::where('anggota_id', $anggota->id)->firstOrFail();
        $this->assertSame('Pengajuan', $pinjaman->status);

        // Pinjaman yang belum disetujui TIDAK boleh dilunasi / dibayar
        $this->asAdmin()->post(route('koperasi.pelunasan.store', $pinjaman), ['bukti_transfer' => $this->png()])->assertSessionHas('error');
        $this->asAdmin()->post(route('koperasi.pinjaman.bayar', $pinjaman), [
            'tanggal_pembayaran' => now()->toDateString(), 'cicilan_ke' => 1, 'bukti_transfer' => $this->png(),
        ])->assertSessionHas('error');
        $this->assertSame('Pengajuan', $pinjaman->fresh()->status);

        // Admin ACC
        $this->assertOk($this->asAdmin()->post(route('koperasi.pinjaman.acc', $pinjaman), ['persen_bunga' => 1, 'alasan_bunga' => 'Uji: tarif khusus', 'potongan_admin' => '10.000']));
        $pinjaman->refresh();
        $this->assertSame('Aktif', $pinjaman->status);
        $this->assertSame(1020000, (int) $pinjaman->sisa_pinjaman);

        // Anggota kirim bukti bayar -> admin verifikasi
        $this->assertOk($asMember()->post(route('koperasi.member.pinjaman.bayar', $pinjaman), [
            'tanggal_pembayaran' => now()->toDateString(), 'bukti_transfer' => $this->png(),
        ]));
        foreach (PengajuanVerifikasi::where('user_id', $memberUser->id)->get() as $v) {
            $this->assertOk($this->asAdmin()->post(route('koperasi.verifikasi.setujui', $v)));
            $this->asAdmin()->get(route('koperasi.verifikasi.unduh', $v))->assertOk();
        }
        // Setelah disetujui, saldo bertambah dan jurnal tercatat
        $this->assertSame(20000, (int) $anggota->fresh()->total_saldo);
        $this->assertSame(20000, (int) $anggota->fresh()->simpanan_sukarela);
        $this->assertSame(1, \App\Models\Koperasi\TransaksiSimpanan::where('anggota_id', $anggota->id)->count());
        $this->assertTrue(\App\Models\Koperasi\JurnalKeuangan::where('jenis', 'SETORAN_SIMPANAN')->where('nominal', 20000)->exists());

        // Admin catat cicilan ke-1 lalu pelunasan
        $this->assertOk($this->asAdmin()->post(route('koperasi.pinjaman.bayar', $pinjaman), [
            'tanggal_pembayaran' => now()->toDateString(), 'cicilan_ke' => 1, 'bukti_transfer' => $this->png('cicilan.png'),
        ]));
        $pinjaman->refresh();
        $this->assertSame(1, (int) $pinjaman->jumlah_cicilan_dibayar);
        $this->assertSame(510000, (int) $pinjaman->sisa_pinjaman);

        $this->asAdmin()->get(route('koperasi.pinjaman.bukti-transfer', $pinjaman))->assertOk();
        $asMember()->get(route('koperasi.pinjaman.bukti-transfer', $pinjaman))->assertOk();

        $this->assertOk($this->asAdmin()->post(route('koperasi.pelunasan.store', $pinjaman), ['bukti_transfer' => $this->png('lunas.png')]));
        $pinjaman->refresh();
        $this->assertSame('Lunas', $pinjaman->status);
        $this->assertSame(0, (int) $pinjaman->sisa_pinjaman);

        // Anggota lain tidak boleh melihat bukti pinjaman ini
        $otherMember = User::where('email', 'anggota.koperasi@ypik.local')->firstOrFail();
        $this->app['auth']->forgetGuards();
        $this->actingAs($otherMember)->get(route('koperasi.pinjaman.bukti-transfer', $pinjaman))->assertForbidden();
    }

    public function test_admin_can_reject_loan_and_rejected_loan_cannot_be_paid(): void
    {
        $anggota = AnggotaKoperasi::whereDoesntHave('pinjaman', fn ($q) => $q->whereIn('status', ['Aktif', 'Menunggak', 'Pengajuan']))->first()
            ?? AnggotaKoperasi::create([
                'id_anggota' => 'AGT-902', 'nama' => 'Tolak Tes', 'no_hp' => '0812000000',
                'tanggal_join' => now()->toDateString(), 'simpanan_pokok' => 0, 'simpanan_wajib' => 0,
                'simpanan_sukarela' => 0, 'total_saldo' => 0,
            ]);

        $pinjaman = Pinjaman::create([
            'anggota_id' => $anggota->id, 'nominal_pinjaman' => 500000, 'tenor' => 5,
            'jumlah_cicilan_dibayar' => 0, 'sisa_pinjaman' => 500000, 'tanggal_pengajuan' => now()->toDateString(),
            'status' => 'Pengajuan', 'status_persetujuan' => 'Menunggu',
            'metode_pencairan' => 'DANA', 'nomor_akun_pencairan' => '081200000000',
        ]);

        $this->assertOk($this->asAdmin()->post(route('koperasi.pinjaman.tolak', $pinjaman), ['alasan' => 'Data belum lengkap']));
        $this->assertSame('Ditolak', $pinjaman->fresh()->status);

        $this->asAdmin()->post(route('koperasi.pelunasan.store', $pinjaman), ['bukti_transfer' => $this->png()])->assertSessionHas('error');
        $this->assertSame('Ditolak', $pinjaman->fresh()->status);
    }
}
