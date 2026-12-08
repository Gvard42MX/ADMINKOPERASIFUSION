<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\JurnalKeuangan;
use App\Models\Koperasi\PembayaranCicilan;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiSimpanan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LedgerService
{
    public static function catat(
        Model $sumber,
        string $jenis,
        string $arah,
        int $nominal,
        ?int $anggotaId,
        string $nomorBukti,
        ?string $keterangan = null
    ): JurnalKeuangan {
        return JurnalKeuangan::updateOrCreate(
            ['referensi_tipe' => $sumber::class, 'referensi_id' => $sumber->getKey()],
            [
                'tanggal' => $sumber->tanggal_pembayaran ?? $sumber->tanggal_transaksi ?? $sumber->tanggal_pengajuan ?? $sumber->tanggal ?? now(),
                'jenis' => $jenis,
                'arah' => $arah,
                'nominal' => $nominal,
                'nomor_bukti' => $nomorBukti,
                'keterangan' => $keterangan,
                'anggota_id' => $anggotaId,
                'dicatat_oleh' => auth()->id(),
            ]
        );
    }

    /**
     * Jurnal untuk transaksi simpanan (setoran = MASUK, penarikan = KELUAR).
     * Aman dipanggil ulang setelah transaksi diubah: entri jurnal yang sama diperbarui.
     */
    public static function catatSimpanan(TransaksiSimpanan $tx): JurnalKeuangan
    {
        $arah = ($tx->arah ?? 'MASUK') === 'KELUAR' ? 'KELUAR' : 'MASUK';
        $bukti = ($arah === 'MASUK' ? 'SMP' : 'TRK') . '-'
            . Carbon::parse($tx->tanggal_transaksi ?? now())->format('Ymd') . '-'
            . str_pad((string) $tx->id, 6, '0', STR_PAD_LEFT);

        return self::catat(
            $tx,
            $arah === 'MASUK' ? 'SETORAN_SIMPANAN' : 'PENARIKAN_SIMPANAN',
            $arah,
            (int) $tx->nominal,
            $tx->anggota_id,
            $bukti,
            $tx->keterangan
        );
    }

    /** Jurnal pencairan dana pinjaman yang disetujui. */
    public static function catatPencairanPinjaman(Pinjaman $pinjaman): JurnalKeuangan
    {
        return self::catat(
            $pinjaman,
            'PENCAIRAN_PINJAMAN',
            'KELUAR',
            (int) $pinjaman->nominal_pinjaman,
            $pinjaman->anggota_id,
            'PJC-' . str_pad((string) $pinjaman->id, 6, '0', STR_PAD_LEFT),
            $pinjaman->keterangan
        );
    }

    /**
     * Riwayat pembayaran (tabel pembayaran_cicilan) + jurnal angsuran untuk pembayaran yang
     * dicatat admin lewat web, sama seperti alur API.
     */
    public static function catatPembayaranPinjaman(
        Pinjaman $pinjaman,
        int $nominalPokok,
        int $denda,
        ?string $tanggal,
        ?string $buktiPath,
        string $keterangan
    ): PembayaranCicilan {
        $payment = PembayaranCicilan::create([
            'pinjaman_id' => $pinjaman->id,
            'tanggal_pembayaran' => $tanggal ?: now()->toDateString(),
            'nominal_pokok' => max(0, $nominalPokok),
            'denda' => max(0, $denda),
            'metode_pembayaran' => $buktiPath ? 'Transfer' : 'Tunai',
            'nomor_bukti' => 'ANG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'bukti_bayar' => $buktiPath,
            'keterangan' => $keterangan,
            'dicatat_oleh' => auth()->id(),
        ]);

        self::catat(
            $payment,
            'ANGSURAN_PINJAMAN',
            'MASUK',
            (int) $payment->nominal_pokok + (int) $payment->denda,
            $pinjaman->anggota_id,
            $payment->nomor_bukti,
            $payment->keterangan
        );

        return $payment;
    }
}
