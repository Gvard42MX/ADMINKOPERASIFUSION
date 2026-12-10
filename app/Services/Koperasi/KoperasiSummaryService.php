<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\TransaksiKasUsaha;
use App\Models\Koperasi\TransaksiSimpanan;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Schema;

/**
 * Angka ringkasan koperasi yang dihitung langsung dari database.
 * Dipakai oleh dashboard koperasi dan dashboard utama (superadmin / unit bisnis).
 */
class KoperasiSummaryService
{
    /** Status pinjaman yang dananya benar-benar disalurkan (bukan pengajuan / ditolak / batal). */
    public const STATUS_DISALURKAN = ['Aktif', 'Menunggak', 'Lunas'];

    public static function tersedia(): bool
    {
        return Schema::hasTable('anggota_koperasi') && Schema::hasTable('pinjaman');
    }

    /**
     * @return array<string, int>
     */
    public static function ringkasan(): array
    {
        $totalPokok = (int) AnggotaKoperasi::sum('simpanan_pokok');
        $totalWajib = (int) AnggotaKoperasi::sum('simpanan_wajib');
        $totalSukarela = (int) AnggotaKoperasi::sum('simpanan_sukarela');

        $berjalan = Pinjaman::whereIn('status', ['Aktif', 'Menunggak']);
        $disalurkan = Pinjaman::whereIn('status', self::STATUS_DISALURKAN);

        // Total kewajiban = pokok + bunga (+ denda berjalan). Yang sudah dibayar = kewajiban - sisa.
        $totalKewajiban = (int) (clone $disalurkan)->sum('nominal_pinjaman')
            + (int) (clone $disalurkan)->sum('total_bunga')
            + (int) (clone $disalurkan)->sum('denda');
        $totalSisa = (int) (clone $disalurkan)->sum('sisa_pinjaman');

        $kasMasuk = (int) TransaksiKasUsaha::where('jenis_transaksi', 'PENERIMAAN')->sum('nominal');
        $kasKeluar = (int) TransaksiKasUsaha::where('jenis_transaksi', 'PENGELUARAN')->sum('nominal');

        return [
            'jumlah_anggota' => AnggotaKoperasi::count(),
            'jumlah_terverifikasi' => AnggotaKoperasi::where('jenis_keanggotaan', AnggotaKoperasi::JENIS_ANGGOTA)->count(),
            'jumlah_umum' => AnggotaKoperasi::where('jenis_keanggotaan', AnggotaKoperasi::JENIS_UMUM)->count(),
            'simpanan_pokok' => $totalPokok,
            'simpanan_wajib' => $totalWajib,
            'simpanan_sukarela' => $totalSukarela,
            'total_simpanan' => $totalPokok + $totalWajib + $totalSukarela,
            'plafond_disalurkan' => (int) (clone $disalurkan)->sum('nominal_pinjaman'),
            'pinjaman_berjalan_jumlah' => (clone $berjalan)->count(),
            'pinjaman_berjalan_sisa' => (int) (clone $berjalan)->sum('sisa_pinjaman'),
            'pinjaman_menunggak_jumlah' => Pinjaman::where('status', 'Menunggak')->count(),
            'pinjaman_menunggak_sisa' => (int) Pinjaman::where('status', 'Menunggak')->sum('sisa_pinjaman'),
            'total_denda' => (int) (clone $berjalan)->sum('denda'),
            'pinjaman_terbayar' => max(0, $totalKewajiban - $totalSisa),
            'pengajuan_menunggu' => Pinjaman::where('status', 'Pengajuan')->count(),
            'verifikasi_menunggu' => Schema::hasTable('pengajuan_verifikasi')
                ? PengajuanVerifikasi::where('status', PengajuanVerifikasi::STATUS_MENUNGGU)->count()
                : 0,
            'kas_usaha_masuk' => $kasMasuk,
            'kas_usaha_keluar' => $kasKeluar,
            'kas_usaha_saldo' => $kasMasuk - $kasKeluar,
        ];
    }

    /**
     * Arus dana per periode: uang masuk = setoran simpanan, uang keluar = penarikan simpanan
     * + pinjaman yang disalurkan. Saldo berjalan dimulai dari akumulasi sebelum periode pertama.
     *
     * @param  array<int, array{0:string,1:CarbonInterface,2:CarbonInterface}>  $periods
     * @return array{labels:array<int,string>,pemasukan:array<int,int>,pengeluaran:array<int,int>,saldo:array<int,int>}
     */
    public static function arusDana(array $periods): array
    {
        $series = ['labels' => [], 'pemasukan' => [], 'pengeluaran' => [], 'saldo' => []];
        if ($periods === []) {
            return $series;
        }

        $firstStart = $periods[0][1]->toDateString();
        $runningSaldo = self::masuk(null, $firstStart) - self::keluar(null, $firstStart);

        foreach ($periods as [$label, $start, $end]) {
            $income = self::masuk($start->toDateString(), $end->toDateString());
            $expense = self::keluar($start->toDateString(), $end->toDateString());
            $runningSaldo += $income - $expense;

            $series['labels'][] = $label;
            $series['pemasukan'][] = $income;
            $series['pengeluaran'][] = $expense;
            $series['saldo'][] = $runningSaldo;
        }

        return $series;
    }

    /**
     * @return array<int, array{0:string,1:CarbonInterface,2:CarbonInterface}>
     */
    public static function periodeBulanan(int $bulan = 6): array
    {
        return collect(range($bulan - 1, 0))->map(fn (int $i) => [
            now()->subMonthsNoOverflow($i)->translatedFormat('M Y'),
            now()->subMonthsNoOverflow($i)->startOfMonth(),
            now()->subMonthsNoOverflow($i)->endOfMonth(),
        ])->all();
    }

    /** $from inklusif; jika $from null dan $to diisi, maka $to eksklusif (akumulasi sebelum periode). */
    private static function masuk(?string $from, string $to): int
    {
        $q = TransaksiSimpanan::where('arah', 'MASUK');

        return (int) self::rentang($q, 'tanggal_transaksi', $from, $to)->sum('nominal');
    }

    private static function keluar(?string $from, string $to): int
    {
        $penarikan = self::rentang(TransaksiSimpanan::where('arah', 'KELUAR'), 'tanggal_transaksi', $from, $to)->sum('nominal');
        $pinjaman = self::rentang(Pinjaman::whereIn('status', self::STATUS_DISALURKAN), 'tanggal_pengajuan', $from, $to)->sum('nominal_pinjaman');

        return (int) $penarikan + (int) $pinjaman;
    }

    private static function rentang($query, string $column, ?string $from, string $to)
    {
        if ($from === null) {
            return $query->whereDate($column, '<', $to);
        }

        return $query->whereDate($column, '>=', $from)->whereDate($column, '<=', $to);
    }
}
