<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use App\Services\Koperasi\PinjamanEligibilityService;
use App\Support\Koperasi\BankPencairan;
use App\Support\Koperasi\MetodePencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pinjaman::with('anggota:id,id_anggota,nama')
            ->latest('tanggal_pengajuan')
            ->latest('id');

        $userApi = $request->user();
        $isMember = $userApi && $userApi->role === UserRole::ANGGOTA_KOPERASI->value;

        if ($isMember) {
            $query->where('anggota_id', $userApi->anggota?->id ?? -1);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (!$isMember && $request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }

        return response()->json([
            'data' => $query->paginate(min((int) $request->input('per_page', 20), 100)),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota_koperasi,id'],
            'nominal_pinjaman' => ['required', 'integer', 'min:1000'],
            'tenor' => ['required', 'integer', 'min:1', 'max:360'],
            'tanggal_pengajuan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'metode_pencairan' => MetodePencairan::validationRule(),
            'nomor_akun_pencairan' => ['required', 'string', 'max:50', 'regex:/^[0-9+]{8,20}$/'],
            'nama_penyedia_pencairan' => ['nullable', 'required_if:metode_pencairan,Bank,Lainnya', 'string', 'max:100'],
        ]);

        $anggota = AnggotaKoperasi::with('user')->findOrFail($data['anggota_id']);

        if ($data['metode_pencairan'] === 'Bank') {
            $errorRekening = BankPencairan::validationError(
                $data['nama_penyedia_pencairan'] ?? null,
                $data['nomor_akun_pencairan'] ?? null,
                $anggota->user->nama_bank ?? null,
                $anggota->user->no_rekening ?? null
            );

            if ($errorRekening) {
                return response()->json([
                    'message' => $errorRekening,
                    'errors' => ['nama_penyedia_pencairan' => [$errorRekening]],
                ], 422);
            }

            $data['nama_penyedia_pencairan'] = BankPencairan::normalize($data['nama_penyedia_pencairan']);
        }

        $alasanBlokir = PinjamanEligibilityService::alasanPengajuanDiblokir((int) $data['anggota_id'], $anggota->user);
        if ($alasanBlokir) {
            return response()->json(['message' => $alasanBlokir], 422);
        }

        $pinjaman = Pinjaman::create([
            'anggota_id' => $data['anggota_id'],
            'nominal_pinjaman' => $data['nominal_pinjaman'],
            'tenor' => $data['tenor'],
            'jumlah_cicilan_dibayar' => 0,
            'sisa_pinjaman' => $data['nominal_pinjaman'],
            'tanggal_pengajuan' => $data['tanggal_pengajuan'],
            'status' => 'Pengajuan',
            'status_persetujuan' => 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null,
            'metode_pencairan' => $data['metode_pencairan'],
            'nomor_akun_pencairan' => $data['nomor_akun_pencairan'],
            'nama_penyedia_pencairan' => $data['nama_penyedia_pencairan'] ?? null,
        ]);

        AuditService::catat('buat_pengajuan_pinjaman', $pinjaman, null, $pinjaman->toArray());

        return response()->json([
            'message' => 'Pengajuan pinjaman berhasil dibuat.',
            'data' => $pinjaman->fresh('anggota'),
        ], 201);
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'nominal_pinjaman' => ['required', 'integer', 'min:1000'],
            'tenor' => ['required', 'integer', 'min:1', 'max:360'],
            'tanggal_pengajuan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:Pengajuan,Disetujui,Ditolak,Aktif,Menunggak,Lunas,Dibatalkan'],
        ]);

        if ($pinjaman->jumlah_cicilan_dibayar > 0 && ($data['nominal_pinjaman'] != $pinjaman->nominal_pinjaman || $data['tenor'] != $pinjaman->tenor)) {
            return response()->json(['message' => 'Pinjaman yang telah dicicil tidak dapat diubah nominal atau tenor.'], 422);
        }

        $before = $pinjaman->toArray();

        DB::transaction(function () use ($pinjaman, $data) {
            $oldStatus = $pinjaman->status;
            $newStatus = $data['status'];

            $updateData = [
                'nominal_pinjaman' => $data['nominal_pinjaman'],
                'tenor' => $data['tenor'],
                'tanggal_pengajuan' => $data['tanggal_pengajuan'],
                'keterangan' => $data['keterangan'] ?? null,
                'status' => $newStatus,
            ];

            if ($newStatus === 'Aktif' && $oldStatus !== 'Aktif') {
                $updateData['sisa_pinjaman'] = $data['nominal_pinjaman'];
            }

            $pinjaman->update($updateData);

            if ($newStatus === 'Aktif' && $oldStatus !== 'Aktif') {
                LedgerService::catat(
                    $pinjaman,
                    'PENCAIRAN_PINJAMAN',
                    'KELUAR',
                    $pinjaman->nominal_pinjaman,
                    $pinjaman->anggota_id,
                    'PJC-' . str_pad((string) $pinjaman->id, 6, '0', STR_PAD_LEFT),
                    $pinjaman->keterangan
                );
            }
        });

        AuditService::catat('ubah_pinjaman', $pinjaman, $before, $pinjaman->fresh()->toArray());

        return response()->json(['data' => $pinjaman->fresh('anggota')]);
    }

    public function approval(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'status_persetujuan' => ['required', 'in:Disetujui,Ditolak'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($pinjaman->status !== 'Pengajuan') {
            return response()->json(['message' => 'Pinjaman ini tidak sedang dalam status pengajuan.'], 422);
        }

        $before = $pinjaman->toArray();
        $pinjaman->update([
            'status_persetujuan' => $data['status_persetujuan'],
            'keterangan' => $data['keterangan'] ?? $pinjaman->keterangan,
            'diperbarui_oleh' => auth()->id(),
        ]);

        AuditService::catat('approval_pinjaman', $pinjaman, $before, $pinjaman->fresh()->toArray());

        return response()->json([
            'message' => $data['status_persetujuan'] === 'Disetujui' ? 'Pengajuan pinjaman berhasil disetujui.' : 'Pengajuan pinjaman berhasil ditolak.',
            'data' => $pinjaman->fresh('anggota'),
        ]);
    }

    public function uploadBuktiTransfer(Request $request, Pinjaman $pinjaman)
    {
        $request->validate([
            'bukti_transfer' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($pinjaman->bukti_transfer) {
            Storage::disk('local')->delete($pinjaman->bukti_transfer);
        }

        $path = $request->file('bukti_transfer')->store('bukti-transfer', 'local');
        $pinjaman->update(['bukti_transfer' => $path]);

        return response()->json([
            'message' => 'Bukti transfer berhasil diunggah.',
            'data' => $pinjaman->fresh('anggota'),
        ]);
    }

    public function batalkan(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate(['alasan_pembatalan' => ['required', 'string', 'max:1000']]);

        if ($pinjaman->jumlah_cicilan_dibayar > 0) {
            return response()->json(['message' => 'Pinjaman yang telah memiliki pembayaran tidak dapat dibatalkan.'], 422);
        }

        $before = $pinjaman->toArray();
        $pinjaman->update([
            'status' => 'Dibatalkan',
            'dibatalkan_pada' => now(),
            'alasan_pembatalan' => $data['alasan_pembatalan'],
        ]);

        AuditService::catat('batalkan_pinjaman', $pinjaman, $before, $pinjaman->fresh()->toArray());

        return response()->json(['data' => $pinjaman->fresh()]);
    }
}
