<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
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
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota belum terhubung dengan akun Anda.');
        }

        if ($request->has('nominal') && is_string($request->nominal)) {
            $cleanNominal = preg_replace('/[^0-9]/', '', $request->nominal);
            $request->merge(['nominal' => $cleanNominal !== '' ? (int) $cleanNominal : null]);
        }

        $data = $request->validate([
            'jenis_simpanan' => ['required', 'in:Pokok,Wajib,Sukarela'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'jenis_simpanan.required' => 'Jenis simpanan wajib dipilih.',
            'jenis_simpanan.in' => 'Jenis simpanan tidak valid.',
            'nominal.required' => 'Nominal simpanan wajib diisi.',
            'nominal.integer' => 'Nominal simpanan harus berupa angka.',
            'nominal.min' => 'Minimal simpanan adalah Rp1.000.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.date' => 'Tanggal transaksi tidak valid.',
        ]);

        $data['anggota_id'] = $anggota->id;
        $this->simpan($data, 'MASUK');

        return redirect()->route('koperasi.member.simpanan')->with('success', 'Setoran simpanan berhasil dicatat.');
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
