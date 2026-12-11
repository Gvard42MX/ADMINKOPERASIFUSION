<?php

namespace App\Http\Controllers\Koperasi;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PelunasanController extends Controller
{
    public function index()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $pinjaman = Pinjaman::with('anggota')
            ->whereIn('status', ['Aktif', 'Menunggak'])
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('koperasi.pelunasan', compact('pinjaman'));
    }

    public function show(Pinjaman $pinjaman)
    {
        return response()->json([
            'id' => $pinjaman->id,
            'name' => $pinjaman->anggota->nama ?? '-',
            'memberId' => $pinjaman->anggota->id_anggota ?? '-',
            'remaining' => (int) $pinjaman->sisa_pinjaman,
            'denda' => (int) $pinjaman->denda,
            'paid' => (int) $pinjaman->jumlah_cicilan_dibayar,
            'tenor' => (int) $pinjaman->tenor,
            'status' => $pinjaman->status,
            'buktiTransfer' => $pinjaman->buktiTransferUrl(),
        ]);
    }

    public function store(Request $request, Pinjaman $pinjaman)
    {
        // Pelunasan wajib didukung bukti pembayaran yang diunggah saat pelunasan dicatat.
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti_transfer.required' => 'Bukti pembayaran pelunasan wajib diunggah.',
        ]);

        if ($pinjaman->status === 'Lunas') {
            return redirect()->back()->with('error', 'Pinjaman ini sudah lunas.');
        }

        if (!in_array($pinjaman->status, ['Aktif', 'Menunggak'], true)) {
            return redirect()->back()->with('error', 'Hanya pinjaman berstatus Aktif atau Menunggak yang dapat dilunasi.');
        }

        $buktiPath = $request->file('bukti_transfer')->store('bukti-pembayaran', 'local');
        $errorMsg = null;

        DB::transaction(function () use ($pinjaman, $buktiPath, &$errorMsg) {
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            // Periksa ulang di dalam kunci: dua pelunasan bersamaan tidak boleh mencatat pembayaran ganda.
            if (!in_array($locked->status, ['Aktif', 'Menunggak'], true) || (int) $locked->sisa_pinjaman <= 0) {
                $errorMsg = 'Pinjaman ini sudah lunas atau tidak lagi dapat dilunasi.';
                return;
            }

            $before = $locked->toArray();
            $dibayar = (int) $locked->sisa_pinjaman;
            $denda = min((int) $locked->denda, $dibayar);

            $locked->update([
                'jumlah_cicilan_dibayar' => $locked->tenor,
                'sisa_pinjaman' => 0,
                'denda' => 0,
                'status' => 'Lunas',
                'tanggal_pelunasan' => now()->toDateString(),
                'bukti_transfer' => $buktiPath,
                'diperbarui_oleh' => auth()->id(),
            ]);

            LedgerService::catatPembayaranPinjaman(
                $locked,
                $dibayar - $denda,
                $denda,
                now()->toDateString(),
                $buktiPath,
                'Pelunasan pinjaman #' . $locked->id . '.'
            );

            $actor = auth()->user()?->role === UserRole::ADMIN_PELUNASAN->value ? 'Petugas pelunasan' : 'Admin';
            AuditService::catat(
                'pelunasan_pinjaman',
                $locked->fresh(),
                $before,
                $locked->fresh()->toArray(),
                $actor . ' mencatat pelunasan pinjaman #' . $locked->id . '.'
            );
        });

        if ($errorMsg) {
            Storage::disk('local')->delete($buktiPath);
            return redirect()->back()->with('error', $errorMsg);
        }

        return redirect()->route('koperasi.pelunasan.index')
            ->with('success', 'Pelunasan pinjaman #' . $pinjaman->id . ' berhasil dicatat.');
    }
}
