<?php

namespace App\Http\Controllers\Koperasi;

use App\Exports\Koperasi\SimpananExport;
use App\Http\Controllers\Controller;
use App\Imports\Koperasi\SimpananImport;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use App\Support\Koperasi\SimplePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SimpananController extends Controller
{
    public function index()
    {
        $anggota = AnggotaKoperasi::orderBy('id_anggota', 'asc')->get();
        $dbTransactions = TransaksiSimpanan::with('anggota')
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $transactions = $dbTransactions->map(fn ($tx) => [
            'id' => $tx->id,
            'memberDbId' => $tx->anggota_id,
            'date' => $tx->tanggal_transaksi->format('d M Y'),
            'rawDate' => $tx->tanggal_transaksi->toDateString(),
            'memberId' => optional($tx->anggota)->id_anggota ?? 'AGT-' . str_pad((string) $tx->anggota_id, 5, '0', STR_PAD_LEFT),
            'name' => optional($tx->anggota)->nama ?? 'N/A',
            'type' => $tx->jenis_simpanan,
            'amount' => (int) $tx->nominal,
            'arah' => $tx->arah ?? 'MASUK',
            'status' => $tx->status,
            'keterangan' => $tx->keterangan ?? '-',
        ]);

        $totalSimpanan = (int) TransaksiSimpanan::query()->sum(TransaksiSimpanan::nominalBersih());
        $totalPokok = (int) TransaksiSimpanan::where('jenis_simpanan', 'Pokok')->sum(TransaksiSimpanan::nominalBersih());
        $totalWajib = (int) TransaksiSimpanan::where('jenis_simpanan', 'Wajib')->sum(TransaksiSimpanan::nominalBersih());
        $totalSukarela = (int) TransaksiSimpanan::where('jenis_simpanan', 'Sukarela')->sum(TransaksiSimpanan::nominalBersih());

        $divisor = $totalSimpanan >= 1000000000 ? 1000000000 : 1000000;
        $unitName = $totalSimpanan >= 1000000000 ? 'Miliar' : 'Juta';
        $currentYear = now()->year;
        $currentMonth = now()->month;

        $dailyLabels = [];
        $dailyData = [];
        $dailyStart = now()->subDays(29)->startOfDay();
        for ($i = 0; $i < 30; $i++) {
            $date = $dailyStart->copy()->addDays($i);
            $dailyLabels[] = $date->format('d M');
            $sumUntilDay = (int) TransaksiSimpanan::where('tanggal_transaksi', '<=', $date->toDateString())->sum(TransaksiSimpanan::nominalBersih());
            $dailyData[] = round($sumUntilDay / $divisor, 2);
        }

        $weeklyLabels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
        $weeklyData = [];
        $initialBeforeThisMonth = (int) TransaksiSimpanan::where(function ($query) use ($currentYear, $currentMonth) {
            $query->whereYear('tanggal_transaksi', '<', $currentYear)
                ->orWhere(fn ($q) => $q->whereYear('tanggal_transaksi', $currentYear)->whereMonth('tanggal_transaksi', '<', $currentMonth));
        })->sum(TransaksiSimpanan::nominalBersih());

        foreach ([7, 14, 21, 31] as $day) {
            $sumThisMonth = (int) TransaksiSimpanan::whereYear('tanggal_transaksi', $currentYear)
                ->whereMonth('tanggal_transaksi', $currentMonth)
                ->whereDay('tanggal_transaksi', '<=', $day)
                ->sum(TransaksiSimpanan::nominalBersih());
            $weeklyData[] = round(($initialBeforeThisMonth + $sumThisMonth) / $divisor, 2);
        }

        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyData = [];
        $initialBeforeThisYear = (int) TransaksiSimpanan::whereYear('tanggal_transaksi', '<', $currentYear)->sum(TransaksiSimpanan::nominalBersih());
        for ($m = 1; $m <= 12; $m++) {
            $sumUpToMonth = (int) TransaksiSimpanan::whereYear('tanggal_transaksi', $currentYear)->whereMonth('tanggal_transaksi', '<=', $m)->sum(TransaksiSimpanan::nominalBersih());
            $monthlyData[] = round(($initialBeforeThisYear + $sumUpToMonth) / $divisor, 2);
        }

        $quarterlyLabels = ['Triwulan 1', 'Triwulan 2', 'Triwulan 3', 'Triwulan 4'];
        $quarterlyData = [];
        for ($q = 1; $q <= 4; $q++) {
            $sumUpToQuarter = (int) TransaksiSimpanan::whereYear('tanggal_transaksi', $currentYear)->whereMonth('tanggal_transaksi', '<=', $q * 3)->sum(TransaksiSimpanan::nominalBersih());
            $quarterlyData[] = round(($initialBeforeThisYear + $sumUpToQuarter) / $divisor, 2);
        }

        $yearlyLabels = [];
        $yearlyData = [];
        for ($y = $currentYear - 3; $y <= $currentYear; $y++) {
            $yearlyLabels[] = (string) $y;
            $yearlyData[] = round(((int) TransaksiSimpanan::whereYear('tanggal_transaksi', '<=', $y)->sum(TransaksiSimpanan::nominalBersih())) / $divisor, 2);
        }

        $chartDataSets = [
            'daily' => ['labels' => $dailyLabels, 'data' => $dailyData],
            'weekly' => ['labels' => $weeklyLabels, 'data' => $weeklyData],
            'monthly' => ['labels' => $monthlyLabels, 'data' => $monthlyData],
            'quarterly' => ['labels' => $quarterlyLabels, 'data' => $quarterlyData],
            'yearly' => ['labels' => $yearlyLabels, 'data' => $yearlyData],
            'unit' => $unitName,
        ];

        return view('koperasi.simpanan', [
            'anggota' => $anggota,
            'transactions' => $transactions->values(),
            'totalSimpanan' => $totalSimpanan,
            'totalPokok' => $totalPokok,
            'totalWajib' => $totalWajib,
            'totalSukarela' => $totalSukarela,
            'chartDataSets' => $chartDataSets,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota_koperasi,id'],
            'jenis_simpanan' => ['required', 'in:Pokok,Wajib,Sukarela'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal_transaksi' => ['required', 'date'],
            'status' => ['required', 'in:Aktif,Lunas'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $tx = DB::transaction(function () use ($data) {
            $member = AnggotaKoperasi::lockForUpdate()->findOrFail($data['anggota_id']);
            $field = match ($data['jenis_simpanan']) {
                'Pokok' => 'simpanan_pokok',
                'Wajib' => 'simpanan_wajib',
                'Sukarela' => 'simpanan_sukarela',
            };

            $member->{$field} = (int) $member->{$field} + (int) $data['nominal'];
            $member->total_saldo = (int) $member->simpanan_pokok + (int) $member->simpanan_wajib + (int) $member->simpanan_sukarela;
            $member->save();

            $tx = TransaksiSimpanan::create([
                'anggota_id' => $data['anggota_id'],
                'jenis_simpanan' => $data['jenis_simpanan'],
                'nominal' => $data['nominal'],
                'arah' => 'MASUK',
                'status' => $data['status'],
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            LedgerService::catatSimpanan($tx);

            return $tx;
        });

        AuditService::catat('tambah_simpanan', $tx, null, $tx->toArray(), 'Menambahkan transaksi simpanan #' . $tx->id . '.');

        return redirect()->route('koperasi.simpanan.index')->with('success', 'Transaksi simpanan berhasil disimpan ke database.');
    }

    public function show(TransaksiSimpanan $transaction)
    {
        $dateNum = $transaction->tanggal_transaksi->format('Ymd');
        $formattedId = 'TX-' . $dateNum . '-' . str_pad((string) $transaction->id, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'id' => $transaction->id,
            'formattedId' => $formattedId,
            'memberDbId' => $transaction->anggota_id,
            'date' => $transaction->tanggal_transaksi->format('d M Y'),
            'rawDate' => $transaction->tanggal_transaksi->toDateString(),
            'memberId' => optional($transaction->anggota)->id_anggota ?? 'AGT-' . str_pad((string) $transaction->anggota_id, 5, '0', STR_PAD_LEFT),
            'name' => optional($transaction->anggota)->nama ?? 'N/A',
            'type' => $transaction->jenis_simpanan,
            'amount' => (int) $transaction->nominal,
            'status' => $transaction->status,
            'keterangan' => $transaction->keterangan ?? '-',
        ]);
    }

    public function update(Request $request, TransaksiSimpanan $transaction)
    {
        $data = $request->validate([
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal_transaksi' => ['required', 'date'],
            'status' => ['required', 'in:Aktif,Lunas'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $before = $transaction->toArray();

        $error = DB::transaction(function () use ($data, $transaction) {
            $member = AnggotaKoperasi::lockForUpdate()->findOrFail($transaction->anggota_id);
            $field = match ($transaction->jenis_simpanan) {
                'Pokok' => 'simpanan_pokok',
                'Wajib' => 'simpanan_wajib',
                'Sukarela' => 'simpanan_sukarela',
            };

            // Setoran menambah saldo, penarikan mengurangi saldo. Batalkan efek nominal lama,
            // lalu terapkan nominal baru sesuai arah transaksinya.
            $tanda = ($transaction->arah ?? 'MASUK') === 'KELUAR' ? -1 : 1;
            $saldoBaru = (int) $member->{$field} - $tanda * (int) $transaction->nominal + $tanda * (int) $data['nominal'];

            if ($saldoBaru < 0) {
                return 'Perubahan ditolak: saldo simpanan ' . strtolower($transaction->jenis_simpanan) . ' anggota akan menjadi negatif.';
            }

            $member->{$field} = $saldoBaru;
            $member->total_saldo = (int) $member->simpanan_pokok + (int) $member->simpanan_wajib + (int) $member->simpanan_sukarela;
            $member->save();

            $transaction->update([
                'nominal' => $data['nominal'],
                'status' => $data['status'],
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            LedgerService::catatSimpanan($transaction->fresh());

            return null;
        });

        if ($error) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        AuditService::catat('ubah_simpanan', $transaction->fresh(), $before, $transaction->fresh()->toArray(), 'Memperbarui transaksi simpanan #' . $transaction->id . '.');

        return redirect()->route('koperasi.simpanan.index')->with('success', 'Transaksi simpanan berhasil diperbarui.');
    }

    public function export()
    {
        return SimpananExport::download();
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120']]);

        try {
            $importer = new SimpananImport();
            $importer->import($request->file('file')->getRealPath());

            return redirect()->route('koperasi.simpanan.index')
                ->with('success', $importer->jumlahBerhasil . ' transaksi simpanan berhasil diimport.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('koperasi.simpanan.index')
                ->with('error', 'Import gagal. Pastikan format dan data Excel valid.');
        }
    }

    public function print()
    {
        $anggota = AnggotaKoperasi::orderBy('tanggal_join', 'desc')->orderBy('id', 'desc')->get();
        return view('koperasi.exports.simpanan-pdf', compact('anggota'));
    }

    public function downloadPdf()
    {
        $anggota = AnggotaKoperasi::orderBy('id_anggota', 'asc')->get();
        $rows = $anggota->map(fn ($item, $index) => [
            $index + 1,
            $item->id_anggota ?? 'AGT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT),
            $item->nama,
            'Rp ' . number_format((int) $item->simpanan_pokok, 0, ',', '.'),
            'Rp ' . number_format((int) $item->simpanan_wajib, 0, ',', '.'),
            'Rp ' . number_format((int) $item->simpanan_sukarela, 0, ',', '.'),
            'Rp ' . number_format((int) $item->total_saldo, 0, ',', '.'),
        ])->all();

        return response(SimplePdf::table(
            'Laporan Simpanan',
            ['No', 'ID Anggota', 'Nama', 'Pokok', 'Wajib', 'Sukarela', 'Total'],
            $rows,
            [
                'Total Simpanan: Rp ' . number_format((int) $anggota->sum('total_saldo'), 0, ',', '.'),
                'Simpanan Pokok: Rp ' . number_format((int) $anggota->sum('simpanan_pokok'), 0, ',', '.'),
                'Simpanan Wajib: Rp ' . number_format((int) $anggota->sum('simpanan_wajib'), 0, ',', '.'),
                'Simpanan Sukarela: Rp ' . number_format((int) $anggota->sum('simpanan_sukarela'), 0, ',', '.'),
            ]
        ), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-simpanan.pdf"',
        ]);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');
        $sheet->fromArray([
            ['id_anggota', 'jenis_simpanan', 'nominal', 'tanggal_transaksi', 'status', 'keterangan'],
            ['AGT-001', 'Pokok', 100000, '2026-09-11', 'Aktif', 'Simpanan pokok'],
            ['AGT-001', 'Wajib', 50000, '2026-09-11', 'Aktif', 'Simpanan wajib'],
        ], null, 'A1');
        foreach (['A' => 20, 'B' => 20, 'C' => 15, 'D' => 22, 'E' => 15, 'F' => 35] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), 'template_import_simpanan.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
