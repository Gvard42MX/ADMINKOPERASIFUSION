<?php

namespace App\Http\Controllers\Koperasi;

use App\Exports\Koperasi\AnggotaExport;
use App\Http\Controllers\Controller;
use App\Imports\Koperasi\AnggotaImport;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use App\Support\Koperasi\SimplePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = AnggotaKoperasi::orderBy('id_anggota', 'asc')->get();
        $totalAnggota = $anggota->count();
        $totalPokok = $anggota->sum('simpanan_pokok');
        $totalSaldo = $anggota->sum('total_saldo');

        return view('koperasi.anggota', compact('anggota', 'totalAnggota', 'totalPokok', 'totalSaldo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_anggota' => 'required|string|max:50|unique:anggota_koperasi,id_anggota',
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|digits:16|unique:anggota_koperasi,nik',
            'no_hp' => 'required|string|max:20',
            'tanggal_join' => 'required|date',
            'simpanan_pokok' => 'nullable|integer|min:0',
            'jenis_keanggotaan' => 'nullable|in:anggota,umum',
        ], [
            'id_anggota.required' => 'ID Anggota wajib diisi.',
            'id_anggota.unique' => 'ID Anggota ini sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'tanggal_join.required' => 'Tanggal bergabung wajib diisi.',
            'simpanan_pokok.integer' => 'Simpanan pokok harus berupa angka.',
            'simpanan_pokok.min' => 'Simpanan pokok tidak boleh negatif.',
        ]);

        $pokok = (int) ($data['simpanan_pokok'] ?? 100000);

        $newMember = DB::transaction(function () use ($data, $pokok) {
            $member = AnggotaKoperasi::create([
                'id_anggota' => $data['id_anggota'],
                'nama' => $data['nama'],
                'nik' => $data['nik'] ?? null,
                'no_hp' => $data['no_hp'],
                'tanggal_join' => $data['tanggal_join'],
                'simpanan_pokok' => $pokok,
                'simpanan_wajib' => 0,
                'simpanan_sukarela' => 0,
                'total_saldo' => $pokok,
            ]);

            // Data yang diinput admin langsung dianggap terverifikasi, kecuali dipilih "Umum".
            if (($data['jenis_keanggotaan'] ?? AnggotaKoperasi::JENIS_ANGGOTA) === AnggotaKoperasi::JENIS_ANGGOTA) {
                $member->verifikasi((string) auth()->id());
            }

            if ($pokok > 0) {
                $tx = TransaksiSimpanan::create([
                    'anggota_id' => $member->id,
                    'jenis_simpanan' => 'Pokok',
                    'arah' => 'MASUK',
                    'nominal' => $pokok,
                    'status' => 'Lunas',
                    'tanggal_transaksi' => $data['tanggal_join'],
                    'keterangan' => 'Simpanan pokok awal pendaftaran anggota.',
                ]);
                LedgerService::catatSimpanan($tx);
            }

            return $member;
        });

        AuditService::catat('tambah_anggota', $newMember, null, $newMember->toArray(), 'Menambahkan anggota ' . $newMember->nama . '.');

        return redirect()->route('koperasi.anggota.index')->with('success', 'Anggota baru berhasil ditambahkan.');
    }

    public function show(AnggotaKoperasi $anggota)
    {
        $anggota->load([
            'transactions' => fn ($q) => $q->orderBy('tanggal_transaksi', 'desc')->orderBy('id', 'desc'),
            'pinjaman' => fn ($q) => $q->orderBy('tanggal_pengajuan', 'desc')->orderBy('id', 'desc'),
        ]);

        return view('koperasi.anggota-detail', compact('anggota'));
    }

    public function update(Request $request, AnggotaKoperasi $anggota)
    {
        $data = $request->validate([
            'id_anggota' => 'required|string|max:50|unique:anggota_koperasi,id_anggota,' . $anggota->id,
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|digits:16|unique:anggota_koperasi,nik,' . $anggota->id,
            'no_hp' => 'required|string|max:20',
            'tanggal_join' => 'required|date',
            'simpanan_pokok' => 'required|integer|min:0',
            'simpanan_wajib' => 'required|integer|min:0',
            'simpanan_sukarela' => 'required|integer|min:0',
        ]);

        $before = $anggota->toArray();
        $data['total_saldo'] = (int) $data['simpanan_pokok'] + (int) $data['simpanan_wajib'] + (int) $data['simpanan_sukarela'];

        DB::transaction(function () use ($anggota, $data) {
            $lockedAnggota = AnggotaKoperasi::whereKey($anggota->id)->lockForUpdate()->firstOrFail();

            foreach (['Pokok' => 'simpanan_pokok', 'Wajib' => 'simpanan_wajib', 'Sukarela' => 'simpanan_sukarela'] as $type => $field) {
                $oldVal = (int) $lockedAnggota->{$field};
                $newVal = (int) $data[$field];
                $delta = $newVal - $oldVal;

                if ($delta !== 0) {
                    $tx = TransaksiSimpanan::create([
                        'anggota_id' => $lockedAnggota->id,
                        'jenis_simpanan' => $type,
                        'arah' => $delta > 0 ? 'MASUK' : 'KELUAR',
                        'nominal' => abs($delta),
                        'status' => $type === 'Pokok' ? 'Lunas' : 'Aktif',
                        'tanggal_transaksi' => now()->toDateString(),
                        'keterangan' => 'Penyesuaian saldo simpanan melalui edit anggota.',
                    ]);
                    LedgerService::catatSimpanan($tx);
                }
            }

            $lockedAnggota->update($data);
        });

        AuditService::catat('ubah_anggota', $anggota->fresh(), $before, $anggota->fresh()->toArray(), 'Memperbarui data anggota ' . $anggota->nama . '.');

        return redirect()->route('koperasi.anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function verifikasi(AnggotaKoperasi $anggota)
    {
        $before = $anggota->toArray();
        $anggota->verifikasi((string) auth()->id());
        AuditService::catat('verifikasi_anggota', $anggota, $before, $anggota->toArray(), 'Memverifikasi ' . $anggota->nama . ' sebagai anggota (' . $anggota->kode_anggota . ').');

        return back()->with('success', $anggota->nama . ' diverifikasi sebagai anggota dengan kode ' . $anggota->kode_anggota . '.');
    }

    public function batalkanVerifikasi(AnggotaKoperasi $anggota)
    {
        $before = $anggota->toArray();
        $anggota->batalkanVerifikasi();
        AuditService::catat('batal_verifikasi_anggota', $anggota, $before, $anggota->toArray(), 'Mengubah ' . $anggota->nama . ' menjadi umum.');

        return back()->with('success', $anggota->nama . ' sekarang berstatus Umum.');
    }

    public function print()
    {
        $anggota = AnggotaKoperasi::orderBy('id_anggota', 'asc')->get();
        return view('koperasi.exports.anggota-print', compact('anggota'));
    }

    public function export()
    {
        return AnggotaExport::download();
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120'],
        ]);

        try {
            $importer = new AnggotaImport();
            $importer->import($request->file('file')->getRealPath());

            return redirect()->route('koperasi.anggota.index')
                ->with('success', $importer->jumlahBerhasil . ' data anggota berhasil diimport.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('koperasi.anggota.index')
                ->with('error', 'Import gagal. Pastikan format file Excel sesuai template.');
        }
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');
        $sheet->fromArray([
            ['id_anggota', 'nama', 'no_hp', 'tanggal_join'],
            ['AGT-001', 'Budi Santoso', '081234567890', '2026-09-10'],
        ], null, 'A1');
        foreach (['A' => 20, 'B' => 30, 'C' => 20, 'D' => 20] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), 'template_import_anggota.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function downloadPdf()
    {
        $anggota = AnggotaKoperasi::orderBy('id_anggota', 'asc')->get();
        $rows = $anggota->map(fn ($item, $index) => [
            $index + 1,
            optional($item->tanggal_join ?? $item->created_at)->format('d M Y'),
            $item->id_anggota ?? 'AGT-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT),
            $item->nama,
            $item->no_hp ?? '-',
            'Rp ' . number_format((int) $item->simpanan_pokok, 0, ',', '.'),
            'Rp ' . number_format((int) $item->simpanan_wajib, 0, ',', '.'),
            'Rp ' . number_format((int) $item->simpanan_sukarela, 0, ',', '.'),
            'Rp ' . number_format((int) $item->total_saldo, 0, ',', '.'),
        ])->all();

        return response(SimplePdf::table(
            'Data Anggota Koperasi',
            ['No', 'Tanggal', 'ID', 'Nama', 'HP', 'Pokok', 'Wajib', 'Sukarela', 'Total'],
            $rows,
            ['Total anggota: ' . number_format($anggota->count(), 0, ',', '.')]
        ), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="data-anggota-koperasi.pdf"',
        ]);
    }

    public function destroy(AnggotaKoperasi $anggota)
    {
        // Menghapus anggota ikut menghapus (cascade) seluruh pinjaman & transaksi simpanannya,
        // jadi tolak bila masih ada kewajiban atau saldo yang berjalan.
        $pinjamanBerjalan = $anggota->pinjaman()->whereIn('status', ['Pengajuan', 'Aktif', 'Menunggak'])->count();
        $saldo = (int) $anggota->simpanan_pokok + (int) $anggota->simpanan_wajib + (int) $anggota->simpanan_sukarela;

        if ($pinjamanBerjalan > 0 || $saldo > 0) {
            return redirect()->route('koperasi.anggota.index')->with(
                'error',
                'Anggota ' . $anggota->nama . ' tidak dapat dihapus karena masih memiliki '
                . ($pinjamanBerjalan > 0 ? $pinjamanBerjalan . ' pinjaman berjalan/pengajuan' : '')
                . ($pinjamanBerjalan > 0 && $saldo > 0 ? ' dan ' : '')
                . ($saldo > 0 ? 'saldo simpanan Rp' . number_format($saldo, 0, ',', '.') : '')
                . '. Selesaikan terlebih dahulu.'
            );
        }

        $before = $anggota->toArray();
        $anggota->delete();
        AuditService::catat('hapus_anggota', null, $before, null, 'Menghapus anggota ' . ($before['nama'] ?? '-') . '.');

        return redirect()->route('koperasi.anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
