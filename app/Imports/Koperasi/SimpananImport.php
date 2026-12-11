<?php

namespace App\Imports\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class SimpananImport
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

        DB::transaction(function () use ($rows, $headers) {
            foreach (array_slice($rows, 1) as $rawRow) {
                $row = [];
                foreach ($headers as $idx => $key) {
                    $row[$key] = $rawRow[$idx] ?? null;
                }

                $idAnggota = trim((string) ($row['id_anggota'] ?? ''));
                $jenisSimpanan = trim((string) ($row['jenis_simpanan'] ?? ''));
                $nominal = $row['nominal'] ?? null;
                $tanggalTransaksi = $row['tanggal_transaksi'] ?? null;
                $status = trim((string) ($row['status'] ?? 'Aktif'));
                $keterangan = trim((string) ($row['keterangan'] ?? ''));

                if ($idAnggota === '' && $jenisSimpanan === '' && empty($nominal) && empty($tanggalTransaksi)) {
                    $this->jumlahDilewati++;
                    continue;
                }

                $anggota = AnggotaKoperasi::where('id_anggota', $idAnggota)->lockForUpdate()->first();
                if (!$anggota) {
                    throw new \Exception("ID Anggota {$idAnggota} tidak ditemukan di database.");
                }

                if (!in_array($jenisSimpanan, ['Pokok', 'Wajib', 'Sukarela'], true)) {
                    throw new \Exception("Jenis simpanan '{$jenisSimpanan}' tidak valid untuk anggota {$idAnggota}.");
                }

                $nominalInt = (int) $nominal;
                if ($nominalInt < 1000) {
                    throw new \Exception("Nominal simpanan untuk {$idAnggota} minimal Rp1.000.");
                }

                if (!in_array($status, ['Aktif', 'Lunas'], true)) {
                    throw new \Exception("Status '{$status}' tidak valid untuk anggota {$idAnggota}.");
                }

                $tanggal = now()->toDateString();
                if (!empty($tanggalTransaksi)) {
                    $tanggal = is_numeric($tanggalTransaksi)
                        ? Carbon::instance(ExcelDate::excelToDateTimeObject($tanggalTransaksi))->format('Y-m-d')
                        : Carbon::parse((string) $tanggalTransaksi)->format('Y-m-d');
                }

                $field = match ($jenisSimpanan) {
                    'Pokok' => 'simpanan_pokok',
                    'Wajib' => 'simpanan_wajib',
                    'Sukarela' => 'simpanan_sukarela',
                };

                $anggota->{$field} = (int) $anggota->{$field} + $nominalInt;
                $anggota->total_saldo = (int) $anggota->simpanan_pokok + (int) $anggota->simpanan_wajib + (int) $anggota->simpanan_sukarela;
                $anggota->save();

                $tx = TransaksiSimpanan::create([
                    'anggota_id' => $anggota->id,
                    'jenis_simpanan' => $jenisSimpanan,
                    'arah' => 'MASUK',
                    'nominal' => $nominalInt,
                    'status' => $status,
                    'tanggal_transaksi' => $tanggal,
                    'keterangan' => $keterangan ?: null,
                ]);

                LedgerService::catatSimpanan($tx);
                AuditService::catat(
                    'import_simpanan',
                    $tx,
                    null,
                    $tx->toArray(),
                    'Import simpanan ' . $jenisSimpanan . ' untuk ' . $anggota->nama . '.'
                );

                $this->jumlahBerhasil++;
            }
        });
    }
}
