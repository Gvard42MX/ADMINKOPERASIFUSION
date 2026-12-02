<?php

namespace App\Exports\Koperasi;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanExport
{
    public static function safeCell(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }

        return preg_match('/^[\=+\-@\t\r]/', ltrim($value)) ? "'" . $value : $value;
    }

    public static function downloadXlsx(array $headers, array $rows, string $filename, string $title = 'Data'): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr(preg_replace('/[^A-Za-z0-9 _-]/', '', $title) ?: 'Data', 0, 31));
        $sheet->fromArray($headers, null, 'A1');

        if (!empty($rows)) {
            $safeRows = array_map(
                fn (array $row) => array_map([self::class, 'safeCell'], $row),
                $rows
            );
            $sheet->fromArray($safeRows, null, 'A2');
        }

        $colCount = count($headers);
        if ($colCount > 0) {
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount);
            $sheet->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);
            for ($i = 1; $i <= $colCount; $i++) {
                $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        $writer = new Xlsx($spreadsheet);
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) ?: 'export.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $safeName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public static function downloadAny(array $rows, string $name, string $format)
    {
        $headers = ['Tanggal', 'Jenis', 'ID Anggota', 'Nama', 'Keterangan', 'Nominal'];
        $name = preg_replace('/[^A-Za-z0-9_-]/', '_', $name) ?: 'laporan';

        if ($format === 'csv') {
            $stream = fopen('php://temp', 'r+');
            fputcsv($stream, $headers);
            foreach ($rows as $line) {
                fputcsv($stream, array_map([self::class, 'safeCell'], $line));
            }
            rewind($stream);

            return response("\xEF\xBB\xBF" . stream_get_contents($stream), 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"$name.csv\"",
            ]);
        }

        return self::downloadXlsx($headers, $rows, "$name.xlsx", 'Laporan');
    }
}
