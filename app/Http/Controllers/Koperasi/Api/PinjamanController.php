<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengaturanBunga;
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

    /**
     * Transisi status yang sah lewat API. Status akhir (Lunas, Ditolak, Dibatalkan) tidak dapat diubah lagi;
     * Lunas hanya tercapai bila sisa pinjaman sudah 0 (melalui pencatatan pembayaran/pelunasan).
     */
    private const TRANSISI_STATUS = [
        'Pengajuan' => ['Disetujui', 'Ditolak', 'Dibatalkan', 'Aktif'],
        'Disetujui' => ['Aktif', 'Dibatalkan'],
        'Aktif' => ['Menunggak', 'Lunas'],
        'Menunggak' => ['Aktif', 'Lunas'],
        'Lunas' => [],
        'Ditolak' => [],
        'Dibatalkan' => [],
    ];

    private const STATUS_BELUM_DICAIRKAN = ['Pengajuan', 'Disetujui'];

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'nominal_pinjaman' => ['required', 'integer', 'min:1000'],
            'tenor' => ['required', 'integer', 'min:1', 'max:360'],
            'tanggal_pengajuan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:Pengajuan,Disetujui,Ditolak,Aktif,Menunggak,Lunas,Dibatalkan'],
        ]);

        $error = null;
        $before = null;

        DB::transaction(function () use ($pinjaman, $data, &$error, &$before) {
            $locked = Pinjaman::with('anggota')->lockForUpdate()->findOrFail($pinjaman->id);
            $oldStatus = (string) $locked->status;
            $newStatus = $data['status'];
            $belumDicairkan = in_array($oldStatus, self::STATUS_BELUM_DICAIRKAN, true);

            if ($newStatus !== $oldStatus && !in_array($newStatus, self::TRANSISI_STATUS[$oldStatus] ?? [], true)) {
                $error = "Perubahan status dari {$oldStatus} ke {$newStatus} tidak diizinkan.";
                return;
            }

            $nominalAtauTenorBerubah = (int) $data['nominal_pinjaman'] !== (int) $locked->nominal_pinjaman
                || (int) $data['tenor'] !== (int) $locked->tenor;
            if ($nominalAtauTenorBerubah && !$belumDicairkan) {
                $error = 'Nominal atau tenor hanya dapat diubah sebelum pinjaman dicairkan.';
                return;
            }

            $kategori = $locked->kategori_debitur ?: ($locked->anggota?->kategoriBunga() ?? 'Pegawai');
            if ($nominalAtauTenorBerubah) {
                $limit = PengaturanBunga::limitUntuk($kategori);
                if ($limit > 0 && (int) $data['nominal_pinjaman'] > $limit) {
                    $error = 'Nominal pinjaman melebihi limit Rp' . number_format($limit, 0, ',', '.') . " untuk kategori {$kategori}.";
                    return;
                }
            }

            if ($newStatus === 'Lunas' && $oldStatus !== 'Lunas' && (int) $locked->sisa_pinjaman > 0) {
                $error = 'Pinjaman masih memiliki sisa Rp' . number_format((int) $locked->sisa_pinjaman, 0, ',', '.')
                    . '. Status Lunas hanya dapat dicapai melalui pencatatan pembayaran atau pelunasan.';
                return;
            }

            $aktivasi = $newStatus === 'Aktif' && $belumDicairkan;
            if ($aktivasi && $locked->status_persetujuan !== 'Disetujui') {
                $error = 'Pinjaman harus disetujui terlebih dahulu melalui endpoint approval sebelum diaktifkan.';
                return;
            }

            $before = $locked->toArray();

            $updateData = [
                'nominal_pinjaman' => $data['nominal_pinjaman'],
                'tenor' => $data['tenor'],
                'tanggal_pengajuan' => $data['tanggal_pengajuan'],
                'keterangan' => $data['keterangan'] ?? null,
                'status' => $newStatus,
                'diperbarui_oleh' => auth()->id(),
            ];

            if ($belumDicairkan && !$aktivasi) {
                // Belum dicairkan: sisa pinjaman mengikuti nominal.
                $updateData['sisa_pinjaman'] = $data['nominal_pinjaman'];
            }

            if ($aktivasi) {
                // Bunga mengikuti pengaturan bunga kategori debitur, sama seperti alur web.
                $persen = PengaturanBunga::persenUntuk($kategori);
                $totalBunga = (int) round((int) $data['nominal_pinjaman'] * ($persen / 100) * (int) $data['tenor']);
                $updateData += [
                    'kategori_debitur' => $kategori,
                    'persentase_bunga' => $persen,
                    'total_bunga' => $totalBunga,
                    'sisa_pinjaman' => (int) $data['nominal_pinjaman'] + $totalBunga,
                    'tanggal_pencairan' => now(),
                ];
            }

            if ($newStatus === 'Ditolak' && $oldStatus !== 'Ditolak') {
                $updateData['status_persetujuan'] = 'Ditolak';
            }

            if ($newStatus === 'Dibatalkan' && $oldStatus !== 'Dibatalkan') {
                $updateData['dibatalkan_pada'] = now();
            }

            $locked->update($updateData);

            if ($aktivasi) {
                LedgerService::catatPencairanPinjaman($locked->fresh());
            }
        });

        if ($error) {
            return response()->json(['message' => $error], 422);
        }

        AuditService::catat('ubah_pinjaman', $pinjaman->fresh(), $before, $pinjaman->fresh()->toArray());

        return response()->json(['data' => $pinjaman->fresh('anggota')]);
    }

    public function approval(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'status_persetujuan' => ['required', 'in:Disetujui,Ditolak'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $error = null;
        $updated = DB::transaction(function () use ($pinjaman, $data, &$error) {
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);
            if ($locked->status !== 'Pengajuan') {
                $error = 'Pinjaman ini tidak sedang dalam status pengajuan.';
                return null;
            }

            if ($data['status_persetujuan'] === 'Disetujui'
                && \App\Services\Koperasi\PinjamanEligibilityService::memilikiUtangAktif((int) $locked->anggota_id, (int) $locked->id)) {
                $error = \App\Services\Koperasi\PinjamanEligibilityService::pesanUtangAktif();
                return null;
            }

            $before = $locked->toArray();
            $locked->update([
                'status_persetujuan' => $data['status_persetujuan'],
                'keterangan' => $data['keterangan'] ?? $locked->keterangan,
                'diperbarui_oleh' => auth()->id(),
            ]);

            AuditService::catat('approval_pinjaman', $locked, $before, $locked->fresh()->toArray());
            return $locked->fresh('anggota');
        });

        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => $data['status_persetujuan'] === 'Disetujui' ? 'Pengajuan pinjaman berhasil disetujui.' : 'Pengajuan pinjaman berhasil ditolak.',
            'data' => $updated,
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

        $error = null;
        $updated = DB::transaction(function () use ($pinjaman, $data, &$error) {
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            if ($locked->jumlah_cicilan_dibayar > 0) {
                $error = 'Pinjaman yang telah memiliki pembayaran tidak dapat dibatalkan.';
                return null;
            }

            // Pinjaman yang sudah dicairkan tidak dapat dibatalkan tanpa jurnal pembalik.
            if (!in_array($locked->status, self::STATUS_BELUM_DICAIRKAN, true)) {
                $error = 'Hanya pinjaman yang belum dicairkan (Pengajuan/Disetujui) yang dapat dibatalkan.';
                return null;
            }

            $before = $locked->toArray();
            $locked->update([
                'status' => 'Dibatalkan',
                'dibatalkan_pada' => now(),
                'alasan_pembatalan' => $data['alasan_pembatalan'],
            ]);

            AuditService::catat('batalkan_pinjaman', $locked, $before, $locked->fresh()->toArray());
            return $locked->fresh();
        });

        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json(['data' => $updated]);
    }
}
