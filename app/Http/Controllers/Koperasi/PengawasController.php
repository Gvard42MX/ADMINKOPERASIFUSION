<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiKasUsaha;

class PengawasController extends Controller
{
    public function dashboard()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $totalAnggota = AnggotaKoperasi::count();
        $totalSimpanan = AnggotaKoperasi::sum('total_saldo');
        $pinjamanAktif = Pinjaman::where('status', 'Aktif')->get();
        $totalPinjamanAktif = $pinjamanAktif->sum('sisa_pinjaman');
        $jumlahPinjamanAktif = $pinjamanAktif->count();

        return view('koperasi.pengawas.dashboard', compact('totalAnggota', 'totalSimpanan', 'totalPinjamanAktif', 'jumlahPinjamanAktif'));
    }

    public function laporan()
    {
        return view('koperasi.pengawas.laporan');
    }

    public function laporanSimpanan()
    {
        $anggota = AnggotaKoperasi::orderBy('nama', 'asc')->get();
        $totalPokok = (int) $anggota->sum('simpanan_pokok');
        $totalWajib = (int) $anggota->sum('simpanan_wajib');
        $totalSukarela = (int) $anggota->sum('simpanan_sukarela');
        $totalSimpanan = (int) $anggota->sum('total_saldo');

        return view('koperasi.pengawas.laporan-simpanan', compact('anggota', 'totalPokok', 'totalWajib', 'totalSukarela', 'totalSimpanan'));
    }

    public function laporanPinjaman()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $pinjaman = Pinjaman::with('anggota')->orderBy('tanggal_pengajuan', 'desc')->get();
        $totalPlafon = (int) $pinjaman->sum('nominal_pinjaman');
        $totalSisa = (int) $pinjaman->whereIn('status', ['Aktif', 'Menunggak'])->sum('sisa_pinjaman');
        $jumlahAktif = $pinjaman->where('status', 'Aktif')->count();
        $jumlahMenunggak = $pinjaman->where('status', 'Menunggak')->count();
        $jumlahLunas = $pinjaman->where('status', 'Lunas')->count();
        $jumlahPengajuan = $pinjaman->where('status', 'Pengajuan')->count();

        return view('koperasi.pengawas.laporan-pinjaman', compact(
            'pinjaman',
            'totalPlafon',
            'totalSisa',
            'jumlahAktif',
            'jumlahMenunggak',
            'jumlahLunas',
            'jumlahPengajuan'
        ));
    }

    public function laporanKasUsaha()
    {
        $transaksi = TransaksiKasUsaha::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
        $totalPemasukan = (int) $transaksi->where('jenis_transaksi', 'PENERIMAAN')->sum('nominal');
        $totalPengeluaran = (int) $transaksi->where('jenis_transaksi', 'PENGELUARAN')->sum('nominal');
        $saldoKas = $totalPemasukan - $totalPengeluaran;
        $jumlahPemasukan = $transaksi->where('jenis_transaksi', 'PENERIMAAN')->count();
        $jumlahPengeluaran = $transaksi->where('jenis_transaksi', 'PENGELUARAN')->count();

        return view('koperasi.pengawas.laporan-kas-usaha', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'jumlahPemasukan',
            'jumlahPengeluaran'
        ));
    }
}
