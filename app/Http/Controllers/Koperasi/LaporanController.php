<?php

namespace App\Http\Controllers\Koperasi;

use App\Exports\Koperasi\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiKasUsaha;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Support\Koperasi\SimplePdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPokok = (int) AnggotaKoperasi::sum('simpanan_pokok');
        $totalWajib = (int) AnggotaKoperasi::sum('simpanan_wajib');
        $totalSukarela = (int) AnggotaKoperasi::sum('simpanan_sukarela');
        $kasUsahaPenerimaan = (int) TransaksiKasUsaha::whereIn('jenis_transaksi', ['PENERIMAAN', 'MODAL'])->sum('nominal');
        $kasUsahaPengeluaran = (int) TransaksiKasUsaha::where('jenis_transaksi', 'PENGELUARAN')->sum('nominal');

        $realTotalPemasukan = $totalPokok + $totalWajib + $totalSukarela + $kasUsahaPenerimaan;
        $realTotalPengeluaran = (int) Pinjaman::sum('nominal_pinjaman') + $kasUsahaPengeluaran;
        $realOutstandingPinjaman = (int) Pinjaman::whereIn('status', ['Aktif', 'Menunggak'])->sum('sisa_pinjaman');
        $realSaldoAkhir = max(0, $realTotalPemasukan - ($realOutstandingPinjaman + $kasUsahaPengeluaran));

        $simpananTransactions = TransaksiSimpanan::with('anggota')->orderBy('tanggal_transaksi', 'desc')->get()->map(fn ($tx) => [
            'tanggal' => $tx->tanggal_transaksi->format('d M Y, H:i'),
            'raw_date' => $tx->tanggal_transaksi->toDateString(),
            'jenis' => 'SIMPANAN',
            'keterangan' => 'Simpanan ' . $tx->jenis_simpanan . ' - ' . ($tx->anggota->nama ?? 'N/A'),
            'nominal' => (int) $tx->nominal,
            'is_positive' => true,
            'tx_id' => 'TX-' . str_pad((string) $tx->id, 5, '0', STR_PAD_LEFT),
            'member_id' => $tx->anggota->id_anggota ?? 'AGT-' . str_pad((string) $tx->anggota_id, 3, '0', STR_PAD_LEFT),
            'member_name' => $tx->anggota->nama ?? 'N/A',
            'sub_jenis' => 'Simpanan ' . $tx->jenis_simpanan,
        ]);

        $pinjamanTransactions = Pinjaman::with('anggota')->orderBy('tanggal_pengajuan', 'desc')->get()->flatMap(function ($loan) {
            $txs = [[
                'tanggal' => $loan->tanggal_pengajuan->format('d M Y, H:i'),
                'raw_date' => $loan->tanggal_pengajuan->toDateString(),
                'jenis' => 'PINJAMAN',
                'keterangan' => 'Pencairan Pinjaman - ' . ($loan->anggota->nama ?? 'N/A'),
                'nominal' => (int) $loan->nominal_pinjaman,
                'is_positive' => false,
                'loan_id' => 'PJ-' . str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT),
                'member_id' => $loan->anggota->id_anggota ?? 'AGT-' . str_pad((string) $loan->anggota_id, 3, '0', STR_PAD_LEFT),
                'member_name' => $loan->anggota->nama ?? 'N/A',
                'tenor' => $loan->tenor,
                'paid' => $loan->jumlah_cicilan_dibayar,
                'remaining' => $loan->sisa_pinjaman,
                'status' => $loan->status,
                'statusPersetujuan' => $loan->status_persetujuan,
            ]];

            for ($i = 1; $i <= $loan->jumlah_cicilan_dibayar; $i++) {
                $installmentDate = $loan->tanggal_pengajuan->copy()->addMonths($i);
                $installmentAmount = $loan->tenor > 0 ? round($loan->nominal_pinjaman / $loan->tenor) : 0;
                $txs[] = [
                    'tanggal' => $installmentDate->format('d M Y, H:i'),
                    'raw_date' => $installmentDate->toDateString(),
                    'jenis' => 'PINJAMAN',
                    'keterangan' => 'Angsuran Pinjaman - ' . ($loan->anggota->nama ?? 'N/A'),
                    'nominal' => (int) $installmentAmount,
                    'is_positive' => true,
                    'loan_id' => 'PJ-' . str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT),
                    'member_id' => $loan->anggota->id_anggota ?? 'AGT-' . str_pad((string) $loan->anggota_id, 3, '0', STR_PAD_LEFT),
                    'member_name' => $loan->anggota->nama ?? 'N/A',
                    'tenor' => $loan->tenor,
                    'paid' => $loan->jumlah_cicilan_dibayar,
                    'remaining' => $loan->sisa_pinjaman,
                    'status' => $loan->status,
                ];
            }

            return $txs;
        });

        $kasUsahaTransactions = TransaksiKasUsaha::orderBy('tanggal', 'desc')->get()->map(fn ($tx) => [
            'tanggal' => $tx->tanggal->format('d M Y, H:i'),
            'raw_date' => $tx->tanggal->toDateString(),
            'jenis' => 'KAS USAHA',
            'keterangan' => $tx->keterangan,
            'nominal' => (int) $tx->nominal,
            'is_positive' => in_array($tx->jenis_transaksi, ['PENERIMAAN', 'MODAL'], true),
            'tx_id' => 'TX-' . $tx->tanggal->format('dmy') . '-YPIK-' . str_pad((string) $tx->id, 5, '0', STR_PAD_LEFT),
            'member_id' => 'N/A',
            'member_name' => 'Yayasan YPIK',
            'sub_jenis' => 'Kas Usaha',
        ]);

        $realTransactions = $simpananTransactions->concat($pinjamanTransactions)->concat($kasUsahaTransactions)
            ->sortByDesc(fn ($tx) => $tx['raw_date'])->values()->all();

        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        $realPeriodSimpanan = (int) TransaksiSimpanan::whereBetween('tanggal_transaksi', [$currentMonthStart, $currentMonthEnd])->sum('nominal');
        $realPeriodKasIn = (int) TransaksiKasUsaha::whereIn('jenis_transaksi', ['PENERIMAAN', 'MODAL'])->whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])->sum('nominal');
        $realPeriodPemasukan = $realPeriodSimpanan + $realPeriodKasIn;

        $realPeriodPinjaman = (int) Pinjaman::whereBetween('tanggal_pengajuan', [$currentMonthStart, $currentMonthEnd])->sum('nominal_pinjaman');
        $realPeriodKasOut = (int) TransaksiKasUsaha::where('jenis_transaksi', 'PENGELUARAN')->whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])->sum('nominal');
        $realPeriodPengeluaran = $realPeriodPinjaman + $realPeriodKasOut;
        $realPeriodSaldo = $realPeriodPemasukan - $realPeriodPengeluaran;

        $realPeriodTransaksiCount = TransaksiSimpanan::whereBetween('tanggal_transaksi', [$currentMonthStart, $currentMonthEnd])->count()
            + Pinjaman::whereBetween('tanggal_pengajuan', [$currentMonthStart, $currentMonthEnd])->count()
            + TransaksiKasUsaha::whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])->count();

        return view('koperasi.laporan', compact(
            'realSaldoAkhir',
            'realTotalPemasukan',
            'realTotalPengeluaran',
            'realTransactions',
            'realPeriodPemasukan',
            'realPeriodPengeluaran',
            'realPeriodSaldo',
            'realPeriodTransaksiCount'
        ));
    }

    public function export(string $format)
    {
        abort_unless(in_array($format, ['pdf', 'excel', 'csv'], true), 404);

        $rows = [];
        foreach (TransaksiSimpanan::with('anggota')->orderBy('tanggal_transaksi')->get() as $tx) {
            $rows[] = [
                $tx->tanggal_transaksi->format('Y-m-d'),
                'SIMPANAN',
                $tx->anggota->id_anggota ?? ('AGT-' . str_pad((string) $tx->anggota_id, 3, '0', STR_PAD_LEFT)),
                $tx->anggota->nama ?? '-',
                $tx->keterangan,
                ($tx->status === 'Lunas' ? 1 : -1) * (int) $tx->nominal,
            ];
        }
        foreach (Pinjaman::with('anggota')->orderBy('tanggal_pengajuan')->get() as $loan) {
            $rows[] = [
                $loan->tanggal_pengajuan->format('Y-m-d'),
                'PINJAMAN',
                $loan->anggota->id_anggota ?? ('AGT-' . str_pad((string) $loan->anggota_id, 3, '0', STR_PAD_LEFT)),
                $loan->anggota->nama ?? '-',
                'Pencairan pinjaman #' . $loan->id . ' (' . $loan->status . ')',
                -(int) $loan->nominal_pinjaman,
            ];
        }
        foreach (TransaksiKasUsaha::orderBy('tanggal')->get() as $tx) {
            $rows[] = [
                $tx->tanggal->format('Y-m-d'),
                'KAS USAHA',
                'N/A',
                'Yayasan YPIK',
                $tx->keterangan,
                ($tx->jenis_transaksi === 'PENGELUARAN' ? -1 : 1) * (int) $tx->nominal,
            ];
        }

        $name = 'laporan-keuangan-' . now()->format('Ymd');
        if ($format === 'pdf') {
            $pdfRows = array_map(fn ($r) => [$r[0], $r[1], $r[2], $r[3], $r[4], number_format($r[5], 0, ',', '.')], $rows);
            return response(
                SimplePdf::table('Laporan Keuangan', ['Tanggal', 'Jenis', 'ID Anggota', 'Nama', 'Keterangan', 'Nominal'], $pdfRows, ['Total Transaksi: ' . count($rows), 'Dicetak: ' . now()->format('d-m-Y H:i')]),
                200,
                ['Content-Type' => 'application/pdf', 'Content-Disposition' => "attachment; filename=\"$name.pdf\""]
            );
        }

        return LaporanExport::downloadAny($rows, $name, $format);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');
        $sheet->fromArray([
            ['tanggal', 'jenis_transaksi', 'keterangan', 'nominal'],
            ['2026-01-15', 'PENERIMAAN', 'Hasil penjualan warung', 500000],
        ], null, 'A1');
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setWidth(24);
        }
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), 'template_import_laporan.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120']]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            $imported = 0;

            foreach (array_slice($rows, 1) as $row) {
                $tanggal = trim((string) ($row['A'] ?? ''));
                $jenis = strtoupper(trim((string) ($row['B'] ?? '')));
                $keterangan = trim((string) ($row['C'] ?? ''));
                $nominal = (int) preg_replace('/[^0-9]/', '', (string) ($row['D'] ?? ''));

                if (!$tanggal || !in_array($jenis, ['PENERIMAAN', 'PENGELUARAN', 'MODAL'], true) || $nominal <= 0) {
                    continue;
                }

                TransaksiKasUsaha::create([
                    'tanggal' => $tanggal,
                    'jenis_transaksi' => $jenis,
                    'keterangan' => $keterangan ?: 'Import laporan',
                    'nominal' => $nominal,
                ]);
                $imported++;
            }

            if ($imported === 0) {
                return redirect()->route('koperasi.laporan.index')
                    ->with('error', 'Tidak ada baris valid. Pastikan format: tanggal (YYYY-MM-DD), jenis (PENERIMAAN/PENGELUARAN/MODAL), keterangan, nominal.');
            }

            return redirect()->route('koperasi.laporan.index')->with('success', "$imported transaksi kas usaha berhasil diimport.");
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('koperasi.laporan.index')->with('error', 'Import gagal. Pastikan format Excel valid.');
        }
    }
}
