<?php

namespace App\Imports\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PinjamanImport
{
    public int $jumlahBerhasil = 0;

    public function import(string $filePath): void
    {
        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        if (count($rows) < 2) {
            return;
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);

        foreach (array_slice($rows, 1) as $rawRow) {
            $row = [];
            foreach ($headers as $idx => $key) {
                $row[$key] = $rawRow[$idx] ?? null;
            }

            $idAnggota = trim((string) ($row['id_anggota'] ?? ''));
            if ($idAnggota === '') {
                continue;
            }

            $anggota = AnggotaKoperasi::where('id_anggota', $idAnggota)->first();
            if (!$anggota) {
                continue;
            }

            $nominal = (int) ($row['nominal_pinjaman'] ?? 0);
            $tenor = (int) ($row['tenor'] ?? 0);
            if ($nominal < 1000 || $tenor < 1) {
                continue;
            }

            $rawDate = $row['tanggal_pengajuan'] ?? null;
            $tanggal = is_numeric($rawDate)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($rawDate))->toDateString()
                : Carbon::parse((string) $rawDate)->toDateString();

            Pinjaman::create([
                'anggota_id' => $anggota->id,
                'nominal_pinjaman' => $nominal,
                'tenor' => $tenor,
                'jumlah_cicilan_dibayar' => 0,
                'sisa_pinjaman' => $nominal,
                'tanggal_pengajuan' => $tanggal,
                'status' => 'Aktif',
                'status_persetujuan' => 'Disetujui',
            ]);

            $this->jumlahBerhasil++;
        }
    }
}
