<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiSimpanan;

class KoperasiDashboardController extends Controller
{
    public function index()
    {
        $totalPokok = (int) AnggotaKoperasi::sum('simpanan_pokok');
        $totalWajib = (int) AnggotaKoperasi::sum('simpanan_wajib');
        $totalSukarela = (int) AnggotaKoperasi::sum('simpanan_sukarela');
        $totalSimpanan = $totalPokok + $totalWajib + $totalSukarela;

        $totalPlafond = (int) Pinjaman::sum('nominal_pinjaman');
        $totalPinjamanBerjalan = (int) Pinjaman::whereIn('status', ['Aktif', 'Menunggak'])->sum('sisa_pinjaman');
        $totalPinjamanPaid = $totalPlafond - (int) Pinjaman::sum('sisa_pinjaman');

        $totalKas = max(0, $totalSimpanan - $totalPinjamanBerjalan);
        $kasBank = round($totalKas * 0.9);
        $kasTunai = $totalKas - $kasBank;

        $pinjamanMenunggak = Pinjaman::with('anggota')
            ->where('status', 'Menunggak')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->take(5)
            ->get();

        $cicilanJatuhTempo = Pinjaman::with('anggota')
            ->where('status', 'Aktif')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->take(5)
            ->get();

        $dbTransactions = TransaksiSimpanan::with('anggota')
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Semua periode grafik dihitung dari data asli (sebelumnya mingguan/tahunan dan saldo awal
        // Rp100 juta ditulis statis). Uang masuk = simpanan, uang keluar = pinjaman diajukan.
        $chartData = [
            'mingguan' => $this->buildSeries(collect(range(6, 0))->map(fn (int $i) => [
                now()->subDays($i)->translatedFormat('D'),
                now()->subDays($i)->startOfDay(),
                now()->subDays($i)->endOfDay(),
            ])->all()),
            'bulanan' => $this->buildSeries(collect(range(5, 0))->map(fn (int $i) => [
                now()->subMonths($i)->translatedFormat('M'),
                now()->subMonths($i)->startOfMonth(),
                now()->subMonths($i)->endOfMonth(),
            ])->all()),
            'tahunan' => $this->buildSeries(collect(range(3, 0))->map(fn (int $i) => [
                (string) now()->subYears($i)->year,
                now()->subYears($i)->startOfYear(),
                now()->subYears($i)->endOfYear(),
            ])->all()),
        ];

        return view('koperasi.dashboard', compact(
            'totalPokok',
            'totalWajib',
            'totalSukarela',
            'totalSimpanan',
            'totalPlafond',
            'totalPinjamanBerjalan',
            'totalPinjamanPaid',
            'totalKas',
            'kasBank',
            'kasTunai',
            'pinjamanMenunggak',
            'cicilanJatuhTempo',
            'dbTransactions',
            'chartData'
        ));
    }

    /**
     * @param  array<int, array{0:string,1:\Carbon\CarbonInterface,2:\Carbon\CarbonInterface}>  $periods
     * @return array{labels:array<int,string>,pemasukan:array<int,int>,pengeluaran:array<int,int>,saldo:array<int,int>}
     */
    private function buildSeries(array $periods): array
    {
        $firstStart = $periods[0][1]->toDateString();

        // Saldo berjalan dimulai dari akumulasi sebelum periode pertama.
        $runningSaldo = (int) TransaksiSimpanan::whereDate('tanggal_transaksi', '<', $firstStart)->sum('nominal')
            - (int) Pinjaman::whereDate('tanggal_pengajuan', '<', $firstStart)->sum('nominal_pinjaman');

        $series = ['labels' => [], 'pemasukan' => [], 'pengeluaran' => [], 'saldo' => []];

        foreach ($periods as [$label, $start, $end]) {
            $income = (int) TransaksiSimpanan::whereBetween('tanggal_transaksi', [$start->toDateString(), $end->toDateString()])
                ->sum('nominal');
            $expense = (int) Pinjaman::whereBetween('tanggal_pengajuan', [$start->toDateString(), $end->toDateString()])
                ->sum('nominal_pinjaman');

            $runningSaldo += $income - $expense;

            $series['labels'][] = $label;
            $series['pemasukan'][] = $income;
            $series['pengeluaran'][] = $expense;
            $series['saldo'][] = $runningSaldo;
        }

        return $series;
    }
}
