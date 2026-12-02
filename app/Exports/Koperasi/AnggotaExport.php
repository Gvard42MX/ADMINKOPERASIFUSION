<?php

namespace App\Exports\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnggotaExport
{
    public static function download(): StreamedResponse
    {
        $headers = ['No', 'ID Anggota', 'Nama', 'No HP', 'Tanggal Join', 'Simpanan Pokok', 'Simpanan Wajib', 'Simpanan Sukarela', 'Total Saldo'];

        $rows = AnggotaKoperasi::orderBy('id_anggota', 'asc')
            ->get()
            ->map(function ($anggota, $index) {
                return [
                    $index + 1,
                    $anggota->id_anggota,
                    $anggota->nama,
                    $anggota->no_hp ?? '-',
                    $anggota->tanggal_join?->format('Y-m-d'),
                    $anggota->simpanan_pokok ?? 0,
                    $anggota->simpanan_wajib ?? 0,
                    $anggota->simpanan_sukarela ?? 0,
                    $anggota->total_saldo ?? 0,
                ];
            })
            ->all();

        return LaporanExport::downloadXlsx($headers, $rows, 'data_anggota.xlsx', 'Anggota');
    }
}
