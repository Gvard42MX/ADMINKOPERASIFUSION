<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SimpananController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiSimpanan::with('anggota:id,id_anggota,nama')
            ->latest('tanggal_transaksi')
            ->latest('id');

        $userApi = $request->user();
        $isMember = $userApi && $userApi->role === UserRole::ANGGOTA_KOPERASI->value;

        if ($isMember) {
            $query->where('anggota_id', $userApi->anggota?->id ?? -1);
        }

        foreach (['anggota_id', 'jenis_simpanan', 'arah'] as $field) {
            if ($field === 'anggota_id' && $isMember) {
                continue;
            }
            if ($request->filled($field)) {
                $query->where($field, $request->$field);
            }
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        return response()->json([
            'data' => $query->paginate(min((int) $request->input('per_page', 20), 100)),
        ]);
    }

    public function statistik(Request $request)
    {
        $periode = $request->input('periode', 'bulanan');
        $periodeValid = ['harian', 'mingguan', 'bulanan', 'triwulan', 'tahunan'];

        if (!in_array($periode, $periodeValid, true)) {
            return response()->json([
                'message' => 'Periode tidak valid.',
                'periode_valid' => $periodeValid,
            ], 422);
        }

        $query = TransaksiSimpanan::query();
        $userApi = $request->user();

        if ($userApi && $userApi->role === UserRole::ANGGOTA_KOPERASI->value) {
            $query->where('anggota_id', $userApi->anggota?->id ?? -1);
        }

        if ($request->filled('jenis_simpanan')) {
            $query->where('jenis_simpanan', $request->jenis_simpanan);
        }
        if ($request->filled('arah')) {
            $query->where('arah', $request->arah);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        $sumExpr = "SUM(CASE WHEN arah = 'MASUK' THEN nominal WHEN arah = 'KELUAR' THEN -nominal ELSE 0 END) AS total";

        $data = match ($periode) {
            'harian' => $query->selectRaw("DATE(tanggal_transaksi) AS tanggal, {$sumExpr}")
                ->groupByRaw('DATE(tanggal_transaksi)')->orderBy('tanggal')->get(),
            'mingguan' => $query->selectRaw("YEARWEEK(tanggal_transaksi, 1) AS minggu, {$sumExpr}")
                ->groupByRaw('YEARWEEK(tanggal_transaksi, 1)')->orderBy('minggu')->get(),
            'bulanan' => $query->selectRaw("YEAR(tanggal_transaksi) AS tahun, MONTH(tanggal_transaksi) AS bulan, {$sumExpr}")
                ->groupByRaw('YEAR(tanggal_transaksi), MONTH(tanggal_transaksi)')->orderByRaw('tahun, bulan')->get(),
            'triwulan' => $query->selectRaw("YEAR(tanggal_transaksi) AS tahun, QUARTER(tanggal_transaksi) AS triwulan, {$sumExpr}")
                ->groupByRaw('YEAR(tanggal_transaksi), QUARTER(tanggal_transaksi)')->orderByRaw('tahun, triwulan')->get(),
            'tahunan' => $query->selectRaw("YEAR(tanggal_transaksi) AS tahun, {$sumExpr}")
                ->groupByRaw('YEAR(tanggal_transaksi)')->orderBy('tahun')->get(),
        };

        return response()->json([
            'periode' => $periode,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota_koperasi,id'],
            'jenis_simpanan' => ['required', 'in:Pokok,Wajib,Sukarela'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        return response()->json(['data' => $this->simpan($data, 'MASUK')], 201);
    }

    public function customerStore(Request $request)
    {
        $anggota = auth()->user()->anggota;
        // Akun internal (Pembina) tidak perlu akun anggota terpisah: profilnya dibuat otomatis.
        if (!$anggota && auth()->user()->role === UserRole::PEMBINA->value) {
            $anggota = \App\Http\Controllers\Koperasi\PembinaSimpananController::pastikanAnggota(auth()->user());
        }
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota belum terhubung dengan akun Anda.');
        }

        if ($request->has('nominal') && is_string($request->nominal)) {
            $cleanNominal = preg_replace('/[^0-9]/', '', $request->nominal);
            $request->merge(['nominal' => $cleanNominal !== '' ? (int) $cleanNominal : null]);
        }

        $data = $request->validate([
            'jenis_simpanan' => ['required', 'in:Pokok,Wajib,Sukarela'],
            'nominal' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'tanggal_transaksi' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'jenis_simpanan.required' => 'Jenis simpanan wajib dipilih.',
            'jenis_simpanan.in' => 'Jenis simpanan tidak valid.',
            'nominal.required' => 'Nominal simpanan wajib diisi.',
            'nominal.integer' => 'Nominal simpanan harus berupa angka.',
            'nominal.min' => 'Minimal simpanan adalah Rp1.000.',
            'nominal.max' => 'Nominal simpanan terlalu besar.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.date' => 'Tanggal transaksi tidak valid.',
            'tanggal_transaksi.before_or_equal' => 'Tanggal transaksi tidak boleh di masa depan.',
            'bukti_transfer.required' => 'Bukti transfer setoran wajib diunggah.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        // Setoran anggota tidak langsung menambah saldo: dicatat "Menunggu" dan baru berlaku
        // setelah admin memverifikasi bukti transfernya (menu Verifikasi Anggota).
        $file = $request->file('bukti_transfer');
        $path = $file->store('bukti-setoran', 'local');
        $namaAsli = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $file->getClientOriginalName());

        $tx = DB::transaction(function () use ($data, $anggota, $path, $namaAsli) {
            $tx = TransaksiSimpanan::create([
                'anggota_id' => $anggota->id,
                'jenis_simpanan' => $data['jenis_simpanan'],
                'arah' => 'MASUK',
                'nominal' => $data['nominal'],
                'status' => TransaksiSimpanan::STATUS_MENUNGGU,
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            PengajuanVerifikasi::create([
                'user_id' => auth()->id(),
                'transaksi_simpanan_id' => $tx->id,
                'jenis' => PengajuanVerifikasi::JENIS_SETORAN,
                'file_path' => $path,
                'nama_file_asli' => $namaAsli,
                'keterangan' => 'Setoran simpanan ' . $data['jenis_simpanan'] . ' Rp' . number_format((int) $data['nominal'], 0, ',', '.')
                    . ' tanggal ' . $data['tanggal_transaksi'] . '.',
                'status' => PengajuanVerifikasi::STATUS_MENUNGGU,
            ]);

            return $tx;
        });

        AuditService::catat('ajukan_setoran_simpanan', $tx, null, $tx->toArray(), 'Anggota mengajukan setoran simpanan #' . $tx->id . ' (menunggu verifikasi).');

        return redirect()->route($request->routeIs('koperasi.simpanan-saya.*') ? 'koperasi.simpanan-saya.index' : 'koperasi.member.simpanan')
            ->with('success', 'Setoran berhasil dikirim dan menunggu verifikasi admin. Saldo akan bertambah setelah disetujui.');
    }

    /**
     * Dipanggil saat admin menyetujui setoran anggota: saldo bertambah, transaksi berlaku, jurnal dicatat.
     */
    public static function setujuiSetoran(TransaksiSimpanan $tx): void
    {
        DB::transaction(function () use ($tx) {
            $locked = TransaksiSimpanan::termasukMenunggu()->lockForUpdate()->findOrFail($tx->id);
            if (!$locked->isMenunggu()) {
                return;
            }

            $member = AnggotaKoperasi::lockForUpdate()->findOrFail($locked->anggota_id);
            $field = 'simpanan_' . strtolower($locked->jenis_simpanan);
            $member->$field = (int) $member->$field + (int) $locked->nominal;
            $member->total_saldo = (int) $member->simpanan_pokok + (int) $member->simpanan_wajib + (int) $member->simpanan_sukarela;
            $member->save();

            $locked->update(['status' => 'Aktif']);
            LedgerService::catatSimpanan($locked->fresh());
        });
    }

    public function tarik(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota_koperasi,id'],
            'jenis_simpanan' => ['required', 'in:Pokok,Wajib,Sukarela'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        $member = AnggotaKoperasi::findOrFail($data['anggota_id']);
        $field = 'simpanan_' . strtolower($data['jenis_simpanan']);

        if ($member->$field < $data['nominal']) {
            return response()->json(['message' => 'Saldo simpanan tidak mencukupi.'], 422);
        }

        return response()->json(['data' => $this->simpan($data, 'KELUAR')], 201);
    }

    private function simpan(array $data, string $arah): TransaksiSimpanan
    {
        return DB::transaction(function () use ($data, $arah) {
            $member = AnggotaKoperasi::lockForUpdate()->findOrFail($data['anggota_id']);
            $field = 'simpanan_' . strtolower($data['jenis_simpanan']);

            if ($arah === 'KELUAR' && $member->$field < $data['nominal']) {
                abort(422, 'Saldo simpanan tidak mencukupi.');
            }

            $member->$field += $arah === 'MASUK' ? $data['nominal'] : -$data['nominal'];
            $member->total_saldo = (int) $member->simpanan_pokok + (int) $member->simpanan_wajib + (int) $member->simpanan_sukarela;
            $member->save();

            $tx = TransaksiSimpanan::create($data + [
                'arah' => $arah,
                'status' => 'Aktif',
            ]);

            $bukti = ($arah === 'MASUK' ? 'SMP' : 'TRK') . '-' . now()->format('Ymd') . '-' . str_pad((string) $tx->id, 6, '0', STR_PAD_LEFT);

            LedgerService::catat(
                $tx,
                $arah === 'MASUK' ? 'SETORAN_SIMPANAN' : 'PENARIKAN_SIMPANAN',
                $arah,
                $tx->nominal,
                $tx->anggota_id,
                $bukti,
                $tx->keterangan
            );

            AuditService::catat(
                $arah === 'MASUK' ? 'catat_setoran_simpanan' : 'catat_penarikan_simpanan',
                $tx,
                null,
                $tx->toArray()
            );

            return $tx->fresh('anggota');
        });
    }
}
