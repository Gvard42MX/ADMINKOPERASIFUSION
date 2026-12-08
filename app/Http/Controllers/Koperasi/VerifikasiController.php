<?php

namespace App\Http\Controllers\Koperasi;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Koperasi\Api\SimpananController as SimpananApiController;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\TransaksiSimpanan;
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

        return view('koperasi.verifikasi.index', compact('pengajuan', 'jumlahMenunggu'));
    }

    public function setujui(Request $request, PengajuanVerifikasi $verifikasi)
    {
        if (!$verifikasi->isPending()) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:1000']]);
        $before = $verifikasi->toArray();

        DB::transaction(function () use ($verifikasi, $data) {
            $verifikasi->update([
                'status' => PengajuanVerifikasi::STATUS_DISETUJUI,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ]);

            // Setoran simpanan anggota baru menambah saldo setelah disetujui.
            if ($verifikasi->jenis === PengajuanVerifikasi::JENIS_SETORAN && $verifikasi->transaksiSimpanan) {
                SimpananApiController::setujuiSetoran($verifikasi->transaksiSimpanan);
            }
        });

        AuditService::catat('setujui_verifikasi_anggota', $verifikasi->fresh(), $before, $verifikasi->fresh()->toArray(), 'Admin menyetujui pengajuan verifikasi ' . $verifikasi->jenis . ' #' . $verifikasi->id . '.');

        return redirect()->route('koperasi.verifikasi.index')->with('success', 'Pengajuan verifikasi berhasil disetujui.');
    }

    public function tolak(Request $request, PengajuanVerifikasi $verifikasi)
    {
        if (!$verifikasi->isPending()) {
            return redirect()->route('koperasi.verifikasi.index')->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:1000']]);
        $before = $verifikasi->toArray();

        DB::transaction(function () use ($verifikasi, $data) {
            $verifikasi->update([
                'status' => PengajuanVerifikasi::STATUS_DITOLAK,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_admin' => $data['catatan_admin'],
            ]);

            $tx = $verifikasi->transaksiSimpanan;
            if ($verifikasi->jenis === PengajuanVerifikasi::JENIS_SETORAN && $tx && $tx->isMenunggu()) {
                $tx->update(['status' => TransaksiSimpanan::STATUS_DITOLAK]);
            }
        });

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
}
