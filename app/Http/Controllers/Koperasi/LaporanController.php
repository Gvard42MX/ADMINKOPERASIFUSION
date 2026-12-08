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
    /** Status pinjaman yang dananya sudah benar-benar dicairkan. */
    private const STATUS_DICAIRKAN = ['Aktif', 'Menunggak', 'Lunas'];

    public function index()
    {
        $loanRow = fn (Pinjaman $loan) => [
            'loan_id' => 'PJ-' . str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT),
            'member_id' => $loan->anggota->id_anggota ?? 'AGT-' . str_pad((string) $loan->anggota_id, 3, '0', STR_PAD_LEFT),
            'member_name' => $loan->anggota->nama ?? 'N/A',
            'tenor' => $loan->tenor,
            'paid' => $loan->jumlah_cicilan_dibayar,
            'remaining' => $loan->sisa_pinjaman,
            'status' => $loan->status,
            'statusPersetujuan' => $loan->status_persetujuan,
        ];

        $simpananTransactions = TransaksiSimpanan::with('anggota')->orderBy('tanggal_transaksi', 'desc')->get()->map(function ($tx) {
            $keluar = ($tx->arah ?? 'MASUK') === 'KELUAR';

            return [
                'tanggal' => $tx->tanggal_transaksi->format('d M Y, H:i'),
                'raw_date' => $tx->tanggal_transaksi->toDateString(),
                'jenis' => 'SIMPANAN',
                'keterangan' => ($keluar ? 'Penarikan Simpanan ' : 'Simpanan ') . $tx->jenis_simpanan . ' - ' . ($tx->anggota->nama ?? 'N/A'),
                'nominal' => (int) $tx->nominal,
                'is_positive' => !$keluar,
                'tx_id' => 'TX-' . str_pad((string) $tx->id, 5, '0', STR_PAD_LEFT),
                'member_id' => $tx->anggota->id_anggota ?? 'AGT-' . str_pad((string) $tx->anggota_id, 3, '0', STR_PAD_LEFT),
                'member_name' => $tx->anggota->nama ?? 'N/A',
                'sub_jenis' => ($keluar ? 'Penarikan ' : 'Simpanan ') . $tx->jenis_simpanan,
            ];
        });

        $loans = Pinjaman::with(['anggota', 'pembayaranCicilan'])
            ->whereIn('status', self::STATUS_DICAIRKAN)
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        $pinjamanTransactions = $loans->flatMap(function (Pinjaman $loan) use ($loanRow) {
            $tanggalCair = $loan->tanggal_pencairan ?? $loan->tanggal_pengajuan;
            $txs = [array_merge($loanRow($loan), [
                'tanggal' => $tanggalCair->format('d M Y, H:i'),
                'raw_date' => $tanggalCair->toDateString(),
                'jenis' => 'PINJAMAN',
                'keterangan' => 'Pencairan Pinjaman - ' . ($loan->anggota->nama ?? 'N/A'),
                'nominal' => (int) $loan->nominal_pinjaman,
                'is_positive' => false,
            ])];

            foreach ($loan->pembayaranCicilan as $bayar) {
                $txs[] = array_merge($loanRow($loan), [
                    'tanggal' => $bayar->tanggal_pembayaran->format('d M Y, H:i'),
                    'raw_date' => $bayar->tanggal_pembayaran->toDateString(),
                    'jenis' => 'PINJAMAN',
                    'keterangan' => 'Angsuran Pinjaman - ' . ($loan->anggota->nama ?? 'N/A')
                        . ((int) $bayar->denda > 0 ? ' (termasuk denda)' : ''),
                    'nominal' => (int) $bayar->nominal_pokok + (int) $bayar->denda,
                    'is_positive' => true,
                ]);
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
            ->sortByDesc(fn ($tx) => $tx['raw_date'])->values();

        // Total dihitung dari daftar transaksi yang sama dengan yang ditampilkan,
        // sehingga kartu ringkasan selalu cocok dengan tabel dan export.
        $realTotalPemasukan = (int) $realTransactions->where('is_positive', true)->sum('nominal');
        $realTotalPengeluaran = (int) $realTransactions->where('is_positive', false)->sum('nominal');
        $realSaldoAkhir = $realTotalPemasukan - $realTotalPengeluaran;

        $awalBulan = now()->startOfMonth()->toDateString();
        $akhirBulan = now()->endOfMonth()->toDateString();
        $periode = $realTransactions->filter(fn ($tx) => $tx['raw_date'] >= $awalBulan && $tx['raw_date'] <= $akhirBulan);

        $realPeriodPemasukan = (int) $periode->where('is_positive', true)->sum('nominal');
        $realPeriodPengeluaran = (int) $periode->where('is_positive', false)->sum('nominal');
        $realPeriodSaldo = $realPeriodPemasukan - $realPeriodPengeluaran;
        $realPeriodTransaksiCount = $periode->count();
        $realTransactions = $realTransactions->all();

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
            $keluar = ($tx->arah ?? 'MASUK') === 'KELUAR';
            $rows[] = [
                $tx->tanggal_transaksi->format('Y-m-d'),
                $keluar ? 'PENARIKAN SIMPANAN' : 'SIMPANAN',
                $tx->anggota->id_anggota ?? ('AGT-' . str_pad((string) $tx->anggota_id, 3, '0', STR_PAD_LEFT)),
                $tx->anggota->nama ?? '-',
                $tx->keterangan ?: ('Simpanan ' . $tx->jenis_simpanan),
                ($keluar ? -1 : 1) * (int) $tx->nominal,
            ];
        }
        foreach (Pinjaman::with(['anggota', 'pembayaranCicilan'])->whereIn('status', self::STATUS_DICAIRKAN)->orderBy('tanggal_pengajuan')->get() as $loan) {
            $idAnggota = $loan->anggota->id_anggota ?? ('AGT-' . str_pad((string) $loan->anggota_id, 3, '0', STR_PAD_LEFT));
            $nama = $loan->anggota->nama ?? '-';
            $rows[] = [
                ($loan->tanggal_pencairan ?? $loan->tanggal_pengajuan)->format('Y-m-d'),
                'PENCAIRAN PINJAMAN',
                $idAnggota,
                $nama,
                'Pencairan pinjaman #' . $loan->id . ' (' . $loan->status . ')',
                -(int) $loan->nominal_pinjaman,
            ];
            foreach ($loan->pembayaranCicilan as $bayar) {
                $rows[] = [
                    $bayar->tanggal_pembayaran->format('Y-m-d'),
                    'ANGSURAN PINJAMAN',
                    $idAnggota,
                    $nama,
                    'Angsuran pinjaman #' . $loan->id . ((int) $bayar->denda > 0 ? ' (denda Rp' . number_format((int) $bayar->denda, 0, ',', '.') . ')' : ''),
                    (int) $bayar->nominal_pokok + (int) $bayar->denda,
                ];
            }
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
        usort($rows, fn ($a, $b) => strcmp($a[0], $b[0]));

        $name = 'laporan-keuangan-' . now()->format('Ymd');
        if ($format === 'pdf') {
            $pdfRows = array_map(fn ($r) => [$r[0], $r[1], $r[2], $r[3], $r[4], number_format($r[5], 0, ',', '.')], $rows);
            $saldo = array_sum(array_column($rows, 5));
            return response(
                SimplePdf::table('Laporan Keuangan', ['Tanggal', 'Jenis', 'ID Anggota', 'Nama', 'Keterangan', 'Nominal'], $pdfRows, [
                    'Total Transaksi: ' . count($rows),
                    'Saldo Bersih: Rp ' . number_format($saldo, 0, ',', '.'),
                    'Dicetak: ' . now()->format('d-m-Y H:i'),
                ]),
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
                try {
                    $tanggal = \Illuminate\Support\Carbon::parse($tanggal)->toDateString();
                } catch (\Throwable) {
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
