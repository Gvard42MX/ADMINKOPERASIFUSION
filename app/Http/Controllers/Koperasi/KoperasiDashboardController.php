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

        $months = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        $saldoData = [];
        $runningSaldo = 100000000;

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M');

            $income = (int) TransaksiSimpanan::whereYear('tanggal_transaksi', $date->year)
                ->whereMonth('tanggal_transaksi', $date->month)
                ->sum('nominal');

            $expense = (int) Pinjaman::whereYear('tanggal_pengajuan', $date->year)
                ->whereMonth('tanggal_pengajuan', $date->month)
                ->sum('nominal_pinjaman');

            $pemasukanData[] = $income;
            $pengeluaranData[] = $expense;
            $runningSaldo += ($income - $expense);
            $saldoData[] = (int) max(0, $runningSaldo);
        }

        $chartData = [
            'labels' => $months,
            'pemasukan' => $pemasukanData,
            'pengeluaran' => $pengeluaranData,
            'saldo' => $saldoData,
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
}
