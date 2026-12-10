<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Models\Koperasi\PengaturanBunga;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\PinjamanEligibilityService;
use App\Support\Koperasi\BankPencairan;
use App\Support\Koperasi\MetodePencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberPortalController extends Controller
{
    public function dashboard()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $anggota = auth()->user()->anggota;
        $transaksi = $anggota ? $anggota->transactions()->latest()->take(5)->get() : collect();

        // Pinjaman berjalan milik anggota ini saja (sebelumnya kartu menampilkan Rp0 statis).
        $pinjamanBerjalan = $anggota
            ? $anggota->pinjaman()->whereIn('status', ['Aktif', 'Menunggak'])->get(['sisa_pinjaman', 'status'])
            : collect();
        $sisaPinjaman = (int) $pinjamanBerjalan->sum('sisa_pinjaman');
        $statusPinjaman = $pinjamanBerjalan->contains('status', 'Menunggak')
            ? 'Menunggak'
            : ($pinjamanBerjalan->isNotEmpty() ? 'Aktif' : 'Tidak ada pinjaman berjalan');

        return view('koperasi.customer.dashboard', compact('anggota', 'transaksi', 'sisaPinjaman', 'statusPinjaman'));
    }

    public function simpanan()
    {
        $anggota = auth()->user()->anggota;
        if (!$anggota) {
            abort(404, 'Data anggota belum terhubung dengan akun Anda.');
        }

        $transaksi = $anggota->transactions()->withoutGlobalScope(\App\Models\Koperasi\TransaksiSimpanan::SCOPE_BERLAKU)->latest()->get();

        return view('koperasi.customer.simpanan', compact('anggota', 'transaksi'));
    }

    public function pinjaman()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $anggota = auth()->user()->anggota;
        if (!$anggota) {
            abort(404, 'Data anggota belum terhubung dengan akun Anda.');
        }

        $pinjaman = $anggota->pinjaman()->latest()->get();
        $user = auth()->user();
        $suratKetentuan = PinjamanEligibilityService::suratAktif();
        $suratDisetujui = PinjamanEligibilityService::suratDisetujui($user, $suratKetentuan);
        $utangAktif = PinjamanEligibilityService::utangAktif($anggota->id);
        $blokirPengajuan = PinjamanEligibilityService::alasanPengajuanDiblokir($anggota->id, $user);

        return view('koperasi.customer.pinjaman', compact(
            'anggota',
            'pinjaman',
            'user',
            'suratKetentuan',
            'suratDisetujui',
            'utangAktif',
            'blokirPengajuan'
        ));
    }

    public function storePinjaman(Request $request)
    {
        $anggota = auth()->user()->anggota;
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota belum terhubung dengan akun Anda.');
        }

        $alasanBlokir = PinjamanEligibilityService::alasanPengajuanDiblokir($anggota->id, auth()->user());
        if ($alasanBlokir) {
            return redirect()->route('koperasi.member.pinjaman')->withInput()->with('error', $alasanBlokir);
        }

        if ($request->has('nominal_pinjaman') && is_string($request->nominal_pinjaman)) {
            $cleanNominal = preg_replace('/[^0-9]/', '', $request->nominal_pinjaman);
            $request->merge(['nominal_pinjaman' => $cleanNominal !== '' ? (int) $cleanNominal : null]);
        }

        $data = $request->validate([
            'nominal_pinjaman' => ['required', 'integer', 'min:1000'],
            'tenor' => ['required', 'integer', 'min:1', 'max:60'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'metode_pencairan' => MetodePencairan::validationRule(),
            'nama_penyedia_pencairan' => ['nullable', 'required_if:metode_pencairan,Bank,Lainnya', 'string', 'max:100'],
            'nomor_akun_pencairan' => ['required', 'string', 'max:50', 'regex:/^[0-9+]{8,20}$/'],
        ]);

        if ($data['metode_pencairan'] === 'Bank') {
            $userPencairan = auth()->user();
            $errorRekening = BankPencairan::validationError(
                $data['nama_penyedia_pencairan'] ?? null,
                $data['nomor_akun_pencairan'] ?? null,
                $userPencairan->nama_bank,
                $userPencairan->no_rekening
            );

            if ($errorRekening) {
                return redirect()->back()->withInput()->withErrors(['nama_penyedia_pencairan' => $errorRekening]);
            }

            $data['nama_penyedia_pencairan'] = BankPencairan::normalize($data['nama_penyedia_pencairan']);
        }

        $limit = PengaturanBunga::limitUntuk($anggota->kategoriBunga());
        if ($limit > 0 && (int) $data['nominal_pinjaman'] > $limit) {
            return redirect()->back()->withInput()
                ->with('error', 'Nominal pinjaman melebihi limit. Maksimal Rp' . number_format($limit, 0, ',', '.') . ' untuk kategori Anda.');
        }

        $pinjaman = Pinjaman::create([
            'anggota_id' => $anggota->id,
            'nominal_pinjaman' => $data['nominal_pinjaman'],
            'tenor' => $data['tenor'],
            'jumlah_cicilan_dibayar' => 0,
            'kategori_debitur' => $anggota->kategoriBunga(),
            'sisa_pinjaman' => $data['nominal_pinjaman'],
            'tanggal_pengajuan' => now()->toDateString(),
            'status' => 'Pengajuan',
            'status_persetujuan' => 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null,
            'metode_pencairan' => $data['metode_pencairan'],
            'nomor_akun_pencairan' => $data['nomor_akun_pencairan'],
            'nama_penyedia_pencairan' => $data['nama_penyedia_pencairan'] ?? null,
            'dibuat_oleh' => auth()->id(),
        ]);

        AuditService::catat('pengajuan_pinjaman', $pinjaman->fresh(), null, $pinjaman->fresh()->toArray(), 'Customer mengajukan pinjaman #' . $pinjaman->id . '.');

        return redirect()->route('koperasi.member.pinjaman')
            ->with('success', 'Pengajuan pinjaman berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    public function bayarPinjaman(Request $request, Pinjaman $pinjaman)
    {
        $anggota = auth()->user()->anggota;
        if (!$anggota || $pinjaman->anggota_id !== $anggota->id) {
            abort(403);
        }

        $data = $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'tipe' => 'nullable|in:cicilan,pelunasan',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($pinjaman->status_persetujuan !== 'Disetujui' || !in_array($pinjaman->status, ['Aktif', 'Menunggak'], true) || (int) $pinjaman->sisa_pinjaman <= 0) {
            return redirect()->back()->with('error', 'Pinjaman ini tidak dapat menerima pembayaran.');
        }

        $file = $request->file('bukti_transfer');
        $buktiPath = $file->store('bukti-pembayaran', 'local');
        $tipe = $data['tipe'] ?? 'cicilan';
        $namaAsli = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $file->getClientOriginalName());
        $keterangan = 'Bukti pembayaran pinjaman #' . $pinjaman->id . ' - '
            . ($tipe === 'pelunasan' ? 'Pelunasan dipercepat' : 'Cicilan')
            . ' tanggal ' . $data['tanggal_pembayaran'] . '. Menunggu verifikasi admin.';

        DB::transaction(function () use ($pinjaman, $buktiPath, $namaAsli, $keterangan) {
            PengajuanVerifikasi::create([
                'user_id' => auth()->id(),
                'pinjaman_id' => $pinjaman->id,
                'jenis' => PengajuanVerifikasi::JENIS_PEMBAYARAN,
                'file_path' => $buktiPath,
                'nama_file_asli' => $namaAsli,
                'keterangan' => $keterangan,
                'status' => PengajuanVerifikasi::STATUS_MENUNGGU,
            ]);

            $pinjaman->update(['bukti_transfer' => $buktiPath]);
        });

        AuditService::catat(
            'kirim_bukti_pembayaran_customer',
            $pinjaman->fresh(),
            null,
            $pinjaman->fresh()->toArray(),
            'Customer mengirim bukti ' . ($tipe === 'pelunasan' ? 'pelunasan dipercepat' : 'cicilan') . ' pinjaman #' . $pinjaman->id . ' untuk verifikasi admin.'
        );

        return redirect()->route('koperasi.member.pinjaman')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function riwayat()
    {
        $anggota = auth()->user()->anggota;
        if (!$anggota) {
            abort(404, 'Data anggota belum terhubung dengan akun Anda.');
        }

        $transaksi = $anggota->transactions()->withoutGlobalScope(\App\Models\Koperasi\TransaksiSimpanan::SCOPE_BERLAKU)->latest()->get();

        return view('koperasi.customer.riwayat', compact('anggota', 'transaksi'));
    }

    public function profil()
    {
        $user = auth()->user();
        $anggota = $user->anggota;
        $verifikasi = $user->verifikasiPengajuan()->latest()->limit(10)->get();
        $suratKetentuan = PinjamanEligibilityService::suratAktif();
        $suratDisetujui = PinjamanEligibilityService::suratDisetujui($user, $suratKetentuan);

        return view('koperasi.customer.profil', compact('user', 'anggota', 'verifikasi', 'suratKetentuan', 'suratDisetujui'));
    }
}
