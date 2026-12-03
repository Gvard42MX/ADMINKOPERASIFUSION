<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\TransaksiKasUsaha;
use App\Services\Koperasi\AuditService;
use Illuminate\Http\Request;

class KasUsahaController extends Controller
{
    public function index()
    {
        $dbIncoming = TransaksiKasUsaha::whereIn('jenis_transaksi', ['PENERIMAAN', 'MODAL'])->sum('nominal');
        $dbOutgoing = TransaksiKasUsaha::where('jenis_transaksi', 'PENGELUARAN')->sum('nominal');

        // Hanya dari transaksi tercatat. Sebelumnya ditambah offset statis (Rp12 M / Rp8,5 M)
        // dan saldo awal Rp11,35 jt sehingga angka di layar tidak sesuai data.
        $totalPenerimaan = (int) $dbIncoming;
        $totalPengeluaran = (int) $dbOutgoing;
        $saldoKas = $totalPenerimaan - $totalPengeluaran;

        $rawTransactions = TransaksiKasUsaha::orderBy('tanggal', 'asc')->orderBy('id', 'asc')->get();
        $runningSaldo = 0;
        $transactionsWithSaldo = [];

        foreach ($rawTransactions as $tx) {
            $runningSaldo += $tx->jenis_transaksi === 'PENGELUARAN' ? -$tx->nominal : $tx->nominal;
            $tx->saldo_akhir = $runningSaldo;
            $transactionsWithSaldo[] = $tx;
        }

        $transactions = collect($transactionsWithSaldo)->reverse()->values();

        return view('koperasi.kas-usaha', compact('transactions', 'totalPenerimaan', 'totalPengeluaran', 'saldoKas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_transaksi' => ['required', 'in:PENERIMAAN,PENGELUARAN'],
            'keterangan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1000'],
        ]);

        $tx = TransaksiKasUsaha::create($data);
        AuditService::catat('tambah_kas_usaha', $tx, null, $tx->toArray(), 'Menambahkan transaksi kas usaha.');

        return redirect()->route('koperasi.kas-usaha.index')->with('success', 'Transaksi kas usaha berhasil disimpan.');
    }

    public function show(TransaksiKasUsaha $transaction)
    {
        return response()->json([
            'id' => $transaction->id,
            'tanggal' => $transaction->tanggal->format('Y-m-d\TH:i'),
            'formatted_tanggal' => $transaction->tanggal->format('d M Y, H:i'),
            'jenis_transaksi' => $transaction->jenis_transaksi,
            'keterangan' => $transaction->keterangan,
            'nominal' => (int) $transaction->nominal,
        ]);
    }

    public function update(Request $request, TransaksiKasUsaha $transaction)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_transaksi' => ['required', 'in:PENERIMAAN,PENGELUARAN'],
            'keterangan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1000'],
        ]);

        $before = $transaction->toArray();
        $transaction->update($data);
        AuditService::catat('ubah_kas_usaha', $transaction->fresh(), $before, $transaction->fresh()->toArray(), 'Memperbarui transaksi kas usaha.');

        return redirect()->route('koperasi.kas-usaha.index')->with('success', 'Transaksi kas usaha berhasil diperbarui.');
    }

    public function destroy(TransaksiKasUsaha $transaction)
    {
        $before = $transaction->toArray();
        $transaction->delete();
        AuditService::catat('hapus_kas_usaha', null, $before, null, 'Menghapus transaksi kas usaha.');

        return redirect()->route('koperasi.kas-usaha.index')->with('success', 'Transaksi kas usaha berhasil dihapus.');
    }
}
