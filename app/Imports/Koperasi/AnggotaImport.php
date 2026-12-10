<?php

namespace App\Imports\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AnggotaImport
{
    public int $jumlahBerhasil = 0;
    public int $jumlahDilewati = 0;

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
            $nama = trim((string) ($row['nama'] ?? ''));

            if ($idAnggota === '' || $nama === '') {
                $this->jumlahDilewati++;
                continue;
            }

            $tanggalJoin = null;
            if (!empty($row['tanggal_join'])) {
                try {
                    if (is_numeric($row['tanggal_join'])) {
                        $tanggalJoin = Carbon::instance(ExcelDate::excelToDateTimeObject($row['tanggal_join']))->format('Y-m-d');
                    } else {
                        $tanggalJoin = Carbon::parse((string) $row['tanggal_join'])->format('Y-m-d');
                    }
                } catch (\Throwable) {
                    $tanggalJoin = null;
                }
            }

            $anggota = AnggotaKoperasi::firstOrNew(['id_anggota' => $idAnggota]);
            $baru = !$anggota->exists;

            $anggota->fill([
                'nama' => $nama,
                'no_hp' => !empty($row['no_hp']) ? trim((string) $row['no_hp']) : null,
                'tanggal_join' => $tanggalJoin,
            ])->save();

            // Data baru dari import admin dianggap anggota; status data lama tidak diubah.
            if ($baru) {
                $anggota->verifikasi((string) auth()->id() ?: null);
            }

            $this->jumlahBerhasil++;
        }
    }
}
