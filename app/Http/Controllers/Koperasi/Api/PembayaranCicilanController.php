<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PembayaranCicilan;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranCicilanController extends Controller
{
    public function index(Pinjaman $pinjaman)
    {
        return response()->json([
            'data' => $pinjaman->pembayaranCicilan()
                ->with('pencatat:id,name,nama_lengkap,email')
                ->latest('tanggal_pembayaran')
                ->paginate(20),
        ]);
    }

    public function store(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'tanggal_pembayaran' => ['required', 'date'],
            'nominal_pokok' => ['required', 'integer', 'min:1'],
            'denda' => ['nullable', 'integer', 'min:0'],
            'metode_pembayaran' => ['required', 'in:Tunai,Transfer,QRIS'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'bukti_bayar' => ['nullable', 'string', 'max:255'],
        ]);

        $error = null;

        $payment = DB::transaction(function () use ($data, $pinjaman, &$error) {
            $lockedPinjaman = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            // Diperiksa di dalam kunci: hanya pinjaman yang sudah dicairkan dan belum lunas yang menerima pembayaran.
            if (!in_array($lockedPinjaman->status, ['Aktif', 'Menunggak'], true)) {
                $error = 'Pembayaran hanya dapat dicatat untuk pinjaman berstatus Aktif atau Menunggak.';
                return null;
            }

            if ($data['nominal_pokok'] > $lockedPinjaman->sisa_pinjaman) {
                $error = 'Nominal pokok melebihi sisa pinjaman.';
                return null;
            }

            $payment = PembayaranCicilan::create($data + [
                'pinjaman_id' => $lockedPinjaman->id,
                'denda' => $data['denda'] ?? 0,
                'nomor_bukti' => 'ANG-' . now()->format('Ymd') . '-' . strtoupper(str()->random(6)),
                'dicatat_oleh' => request()->user()->id,
            ]);

            $sisa = max(0, $lockedPinjaman->sisa_pinjaman - $payment->nominal_pokok);
            $lockedPinjaman->update([
                'jumlah_cicilan_dibayar' => $lockedPinjaman->jumlah_cicilan_dibayar + 1,
                'sisa_pinjaman' => $sisa,
                'status' => $sisa === 0 ? 'Lunas' : 'Aktif',
                'diperbarui_oleh' => request()->user()->id,
            ]);

            LedgerService::catat(
                $payment,
                'ANGSURAN_PINJAMAN',
                'MASUK',
                $payment->nominal_pokok + $payment->denda,
                $lockedPinjaman->anggota_id,
                $payment->nomor_bukti,
                $payment->keterangan
            );
            AuditService::catat('catat_pembayaran_cicilan', $payment, null, $payment->toArray());

            return $payment;
        });

        if ($error) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json(['data' => $payment->fresh('pinjaman.anggota')], 201);
    }

    public function update(Request $request, PembayaranCicilan $pembayaran)
    {
        $data = $request->validate([
            'tanggal_pembayaran' => ['required', 'date'],
            'metode_pembayaran' => ['required', 'in:Tunai,Transfer,QRIS'],
            'denda' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'bukti_bayar' => ['nullable', 'string', 'max:255'],
        ]);

        $before = $pembayaran->toArray();
        $pembayaran->update($data);

        LedgerService::catat(
            $pembayaran,
            'ANGSURAN_PINJAMAN',
            'MASUK',
            $pembayaran->nominal_pokok + $pembayaran->denda,
            $pembayaran->pinjaman->anggota_id,
            $pembayaran->nomor_bukti,
            $pembayaran->keterangan
        );
        AuditService::catat('ubah_pembayaran_cicilan', $pembayaran, $before, $pembayaran->fresh()->toArray());

        return response()->json(['data' => $pembayaran->fresh()]);
    }
}
