<?php

namespace App\Exports\Koperasi;

use App\Models\Koperasi\TransaksiSimpanan;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SimpananExport
{
    public static function download(): StreamedResponse
    {
        $headers = ['No', 'ID Simpanan', 'ID Anggota', 'Nama Anggota', 'Jenis Simpanan', 'Nominal', 'Tanggal Transaksi', 'Status', 'Keterangan'];

        $rows = TransaksiSimpanan::with('anggota')
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($transaksi, $index) {
                return [
                    $index + 1,
                    'SP-' . str_pad((string) $transaksi->id, 5, '0', STR_PAD_LEFT),
                    $transaksi->anggota->id_anggota ?? '-',
                    $transaksi->anggota->nama ?? '-',
                    $transaksi->jenis_simpanan,
                    (($transaksi->arah ?? 'MASUK') === 'KELUAR' ? -1 : 1) * (int) $transaksi->nominal,
                    $transaksi->tanggal_transaksi ? $transaksi->tanggal_transaksi->format('Y-m-d') : null,
                    $transaksi->status,
                    $transaksi->keterangan ?? '-',
                ];
            })
            ->all();

        return LaporanExport::downloadXlsx($headers, $rows, 'data_simpanan.xlsx', 'Simpanan');
    }
}
