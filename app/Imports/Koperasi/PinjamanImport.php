<?php

namespace App\Imports\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengaturanBunga;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\PinjamanEligibilityService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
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

        DB::transaction(function () use ($rows, $headers) {
            foreach (array_slice($rows, 1) as $index => $rawRow) {
                $rowNumber = $index + 2;
                $row = [];
                foreach ($headers as $idx => $key) {
                    $row[$key] = $rawRow[$idx] ?? null;
                }

                $idAnggota = trim((string) ($row['id_anggota'] ?? ''));
                if ($idAnggota === '') {
                    continue;
                }

                $anggota = AnggotaKoperasi::where('id_anggota', $idAnggota)->lockForUpdate()->first();
                if (!$anggota) {
                    throw new InvalidArgumentException("Baris {$rowNumber}: Anggota '{$idAnggota}' tidak ditemukan.");
                }

                $nominal = (int) ($row['nominal_pinjaman'] ?? 0);
                $tenor = (int) ($row['tenor'] ?? 0);
                if ($nominal < 1000 || $tenor < 1 || $tenor > 360) {
                    throw new InvalidArgumentException("Baris {$rowNumber}: Nominal atau tenor tidak valid.");
                }

                if (PinjamanEligibilityService::memilikiUtangAktif((int) $anggota->id)) {
                    throw new InvalidArgumentException("Baris {$rowNumber}: Anggota '{$idAnggota}' masih memiliki pinjaman aktif atau pengajuan berjalan.");
                }

                $kategori = $anggota->kategoriBunga();
                $limit = PengaturanBunga::limitUntuk($kategori);
                if ($limit > 0 && $nominal > $limit) {
                    throw new InvalidArgumentException("Baris {$rowNumber}: Nominal melebihi limit kategori {$kategori}.");
                }

                $persen = PengaturanBunga::persenUntuk($kategori);
                $totalBunga = (int) round($nominal * ($persen / 100) * $tenor);

                $rawDate = $row['tanggal_pengajuan'] ?? null;
                $tanggal = is_numeric($rawDate)
                    ? Carbon::instance(ExcelDate::excelToDateTimeObject($rawDate))->toDateString()
                    : Carbon::parse((string) $rawDate)->toDateString();

                $pinjaman = Pinjaman::create([
                    'anggota_id' => $anggota->id,
                    'nominal_pinjaman' => $nominal,
                    'tenor' => $tenor,
                    'kategori_debitur' => $kategori,
                    'persentase_bunga' => $persen,
                    'total_bunga' => $totalBunga,
                    'jumlah_cicilan_dibayar' => 0,
                    'sisa_pinjaman' => $nominal + $totalBunga,
                    'tanggal_pengajuan' => $tanggal,
                    'status' => 'Pengajuan',
                    'status_persetujuan' => 'Menunggu',
                    'dibuat_oleh' => auth()->id(),
                ]);

                AuditService::catat(
                    'import_pinjaman',
                    $pinjaman,
                    null,
                    $pinjaman->toArray(),
                    'Import pengajuan pinjaman #' . $pinjaman->id . ' (menunggu persetujuan).'
                );

                $this->jumlahBerhasil++;
            }
        });
    }
}
