<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Services\Koperasi\KoperasiSummaryService;
use App\Services\Koperasi\PinjamanDendaService;

class KoperasiDashboardController extends Controller
{
    public function index()
    {
        PinjamanDendaService::sinkronHarianJikaPerlu();

        $ringkasan = KoperasiSummaryService::ringkasan();
        $totalPokok = $ringkasan['simpanan_pokok'];
        $totalWajib = $ringkasan['simpanan_wajib'];
        $totalSukarela = $ringkasan['simpanan_sukarela'];
        $totalSimpanan = $ringkasan['total_simpanan'];

        // Plafond & terbayar hanya untuk pinjaman yang benar-benar disalurkan. Rumus lama
        // (plafond - sisa) menghasilkan angka negatif karena sisa sudah termasuk bunga.
        $totalPlafond = $ringkasan['plafond_disalurkan'];
        $totalPinjamanBerjalan = $ringkasan['pinjaman_berjalan_sisa'];
        $totalPinjamanPaid = $ringkasan['pinjaman_terbayar'];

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
            'mingguan' => KoperasiSummaryService::arusDana(collect(range(6, 0))->map(fn (int $i) => [
                now()->subDays($i)->translatedFormat('D'),
                now()->subDays($i)->startOfDay(),
                now()->subDays($i)->endOfDay(),
            ])->all()),
            'bulanan' => KoperasiSummaryService::arusDana(collect(range(5, 0))->map(fn (int $i) => [
                now()->subMonthsNoOverflow($i)->translatedFormat('M'),
                now()->subMonthsNoOverflow($i)->startOfMonth(),
                now()->subMonthsNoOverflow($i)->endOfMonth(),
            ])->all()),
            'tahunan' => KoperasiSummaryService::arusDana(collect(range(3, 0))->map(fn (int $i) => [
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
}
