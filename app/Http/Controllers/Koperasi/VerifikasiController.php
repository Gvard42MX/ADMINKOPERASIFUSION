<?php

namespace App\Http\Controllers\Koperasi;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Koperasi\Api\SimpananController as SimpananApiController;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Models\User;
use App\Services\Koperasi\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanVerifikasi::with(['user', 'reviewer', 'transaksiSimpanan', 'pinjaman']);

        if ($request->filled('status') && in_array($request->status, [
            PengajuanVerifikasi::STATUS_MENUNGGU,
            PengajuanVerifikasi::STATUS_DISETUJUI,
            PengajuanVerifikasi::STATUS_DITOLAK,
        ], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis') && in_array($request->jenis, [
            PengajuanVerifikasi::JENIS_IDENTITAS,
            PengajuanVerifikasi::JENIS_PEMBAYARAN,
            PengajuanVerifikasi::JENIS_SETORAN,
        ], true)) {
            $query->where('jenis', $request->jenis);
        }

        $pengajuan = $query->latest()->paginate(20)->withQueryString();
        $jumlahMenunggu = PengajuanVerifikasi::where('status', PengajuanVerifikasi::STATUS_MENUNGGU)->count();

        // Tampilkan ke admin data anggota yang akan ditautkan bila verifikasi identitas disetujui.
        $calonPenautan = [];
        foreach ($pengajuan as $item) {
            if ($item->jenis === PengajuanVerifikasi::JENIS_IDENTITAS && $item->isPending() && $item->user) {
                $calon = self::anggotaCalonPenautan($item->user);
                if ($calon) {
                    $calonPenautan[$item->id] = $calon;
                }
            }
        }

        return view('koperasi.verifikasi.index', compact('pengajuan', 'jumlahMenunggu', 'calonPenautan'));
    }

    public function setujui(Request $request, PengajuanVerifikasi $verifikasi)
    {
        if (!$verifikasi->isPending()) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:1000']]);
        $before = $verifikasi->toArray();
        $sudahDiproses = false;
        $anggotaDitautkan = null;
        $anggotaSebelum = null;

        DB::transaction(function () use ($verifikasi, $data, &$sudahDiproses, &$anggotaDitautkan, &$anggotaSebelum) {
            // Kunci baris agar setujui/tolak bersamaan tidak memproses pengajuan yang sama dua kali.
            $locked = PengajuanVerifikasi::lockForUpdate()->findOrFail($verifikasi->id);
            if (!$locked->isPending()) {
                $sudahDiproses = true;
                return;
            }

            $locked->update([
                'status' => PengajuanVerifikasi::STATUS_DISETUJUI,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ]);

            // Setoran simpanan anggota baru menambah saldo setelah disetujui.
            if ($locked->jenis === PengajuanVerifikasi::JENIS_SETORAN && $locked->transaksiSimpanan) {
                SimpananApiController::setujuiSetoran($locked->transaksiSimpanan);
            }

            // Verifikasi identitas yang disetujui admin menautkan akun ke data anggota ber-NIK sama.
            if ($locked->jenis === PengajuanVerifikasi::JENIS_IDENTITAS && $locked->user) {
                $calon = self::anggotaCalonPenautan($locked->user, true);
                if ($calon) {
                    $anggotaSebelum = $calon->toArray();
                    $calon->update(['user_id' => $locked->user_id]);
                    $anggotaDitautkan = $calon;
                }
            }
        });

        if ($sudahDiproses) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        AuditService::catat('setujui_verifikasi_anggota', $verifikasi->fresh(), $before, $verifikasi->fresh()->toArray(), 'Admin menyetujui pengajuan verifikasi ' . $verifikasi->jenis . ' #' . $verifikasi->id . '.');

        if ($anggotaDitautkan) {
            AuditService::catat(
                'tautkan_akun_anggota',
                $anggotaDitautkan->fresh(),
                $anggotaSebelum,
                $anggotaDitautkan->fresh()->toArray(),
                'Admin menautkan akun ' . ($verifikasi->user->email ?? '-') . ' ke anggota ' . ($anggotaDitautkan->id_anggota ?? ('#' . $anggotaDitautkan->id)) . ' melalui verifikasi identitas #' . $verifikasi->id . '.'
            );

            return redirect()->route('koperasi.verifikasi.index')->with('success', 'Verifikasi identitas disetujui. Akun telah ditautkan ke anggota ' . ($anggotaDitautkan->id_anggota ?? ('#' . $anggotaDitautkan->id)) . '.');
        }

        return redirect()->route('koperasi.verifikasi.index')->with('success', 'Pengajuan verifikasi berhasil disetujui.');
    }

    public function tolak(Request $request, PengajuanVerifikasi $verifikasi)
    {
        if (!$verifikasi->isPending()) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:1000']]);
        $before = $verifikasi->toArray();

        $sudahDiproses = false;
        DB::transaction(function () use ($verifikasi, $data, &$sudahDiproses) {
            $locked = PengajuanVerifikasi::lockForUpdate()->findOrFail($verifikasi->id);
            if (!$locked->isPending()) {
                $sudahDiproses = true;
                return;
            }

            $locked->update([
                'status' => PengajuanVerifikasi::STATUS_DITOLAK,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_admin' => $data['catatan_admin'],
            ]);

            $tx = $locked->transaksiSimpanan;
            if ($locked->jenis === PengajuanVerifikasi::JENIS_SETORAN && $tx && $tx->isMenunggu()) {
                $tx->update(['status' => TransaksiSimpanan::STATUS_DITOLAK]);
            }
        });

        if ($sudahDiproses) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        AuditService::catat('tolak_verifikasi_anggota', $verifikasi->fresh(), $before, $verifikasi->fresh()->toArray(), 'Admin menolak pengajuan verifikasi ' . $verifikasi->jenis . ' #' . $verifikasi->id . '.');

        return redirect()->route('koperasi.verifikasi.index')->with('success', 'Pengajuan verifikasi ditolak.');
    }

    public function unduh(PengajuanVerifikasi $verifikasi)
    {
        $user = auth()->user();
        if (!$user) {
            abort(401);
        }

        $allowedRoles = [
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ADMIN_KOPERASI->value,
            UserRole::PENGAWAS_KOPERASI->value,
        ];

        if (!in_array($user->role, $allowedRoles, true) && $verifikasi->user_id !== $user->id) {
            abort(403);
        }

        if (!preg_match('/^[a-z0-9-]+\/[A-Za-z0-9_.-]+$/', (string) $verifikasi->file_path) || !Storage::disk('local')->exists($verifikasi->file_path)) {
            abort(404, 'File bukti tidak ditemukan.');
        }

        $nama = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) ($verifikasi->nama_file_asli ?: 'bukti-verifikasi'));

        return Storage::disk('local')->download($verifikasi->file_path, $nama);
    }

    /**
     * Data anggota (belum bertaut akun) yang NIK-nya sama dengan NIK akun anggota koperasi ini.
     * Hanya untuk akun yang belum memiliki data anggota.
     */
    private static function anggotaCalonPenautan(User $user, bool $kunci = false): ?AnggotaKoperasi
    {
        if ($user->role !== UserRole::ANGGOTA_KOPERASI->value || !$user->nik || $user->anggota()->exists()) {
            return null;
        }

        $query = AnggotaKoperasi::where('nik', $user->nik)->whereNull('user_id');

        return ($kunci ? $query->lockForUpdate() : $query)->first();
    }
}
