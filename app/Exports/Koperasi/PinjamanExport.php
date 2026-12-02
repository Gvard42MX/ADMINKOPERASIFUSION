<?php

namespace App\Exports\Koperasi;

use App\Models\Koperasi\Pinjaman;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PinjamanExport
{
    public static function download(): StreamedResponse
    {
        $headers = ['No', 'ID Pinjaman', 'ID Anggota', 'Nama Anggota', 'Nominal Pinjaman', 'Tenor', 'Cicilan Dibayar', 'Sisa Pinjaman', 'Tanggal Pengajuan', 'Status'];

        $rows = Pinjaman::with('anggota')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($loan, $index) {
                return [
                    $index + 1,
                    'PJ-' . str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT),
                    $loan->anggota->id_anggota ?? '-',
                    $loan->anggota->nama ?? '-',
                    $loan->nominal_pinjaman,
                    $loan->tenor,
                    $loan->jumlah_cicilan_dibayar,
                    $loan->sisa_pinjaman,
                    $loan->tanggal_pengajuan?->format('Y-m-d'),
                    $loan->status,
                ];
            })
            ->all();

        return LaporanExport::downloadXlsx($headers, $rows, 'data_pinjaman.xlsx', 'Pinjaman');
    }
}
