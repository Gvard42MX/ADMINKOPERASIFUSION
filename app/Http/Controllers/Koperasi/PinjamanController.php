<?php

namespace App\Http\Controllers\Koperasi;

use App\Enums\User\UserRole;
use App\Exports\Koperasi\PinjamanExport;
use App\Http\Controllers\Controller;
use App\Imports\Koperasi\PinjamanImport;
use App\Mail\Koperasi\NotifikasiTagihanPinjamanMail;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\PengaturanBunga;
use App\Models\Koperasi\Pinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\LedgerService;
use App\Services\Koperasi\PinjamanEligibilityService;
use App\Support\Koperasi\BankPencairan;
use App\Support\Koperasi\MetodePencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PinjamanController extends Controller
{
    public function index()
    {
        \App\Services\Koperasi\PinjamanDendaService::sinkronHarianJikaPerlu();

        $loans = Pinjaman::with(['anggota.user'])
            ->orderBy('tanggal_pengajuan', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($loan) {
                // Hanya email akun yang sudah ditautkan; tidak mencari akun lain berdasarkan NIK.
                $email = $loan->anggota->user->email ?? null;
                $tenor = (int) $loan->tenor;
                $paid = (int) $loan->jumlah_cicilan_dibayar;
                $remainingMonths = max(0, $tenor - $paid);
                $remaining = (int) $loan->sisa_pinjaman;
                $cicilanPerBulan = $remainingMonths > 0 ? (int) round($remaining / $remainingMonths) : $remaining;

                return [
                    'id' => $loan->id,
                    'formattedId' => 'PJ-' . str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT),
                    'memberId' => $loan->anggota->id_anggota ?? 'AGT-' . str_pad((string) $loan->anggota->id, 3, '0', STR_PAD_LEFT),
                    'name' => $loan->anggota->nama,
                    'email' => $email,
                    'phone' => $loan->anggota->no_hp ?? $loan->anggota->user->no_hp ?? '-',
                    'date' => $loan->tanggal_pengajuan->format('Y-m-d'),
                    'formattedDate' => $loan->tanggal_pengajuan->format('d M Y'),
                    'amount' => (int) $loan->nominal_pinjaman,
                    'tenor' => $loan->tenor,
                    'kategori' => $loan->kategori_debitur ?? 'Pegawai',
                    'persenBunga' => (float) ($loan->persentase_bunga ?? 0),
                    'totalBunga' => (int) ($loan->total_bunga ?? 0),
                    'potonganAdmin' => (int) ($loan->potongan_admin ?? 0),
                    'paid' => $loan->jumlah_cicilan_dibayar,
                    'remaining' => (int) $loan->sisa_pinjaman,
                    'cicilanPerBulan' => $cicilanPerBulan,
                    'cicilanKe' => min($tenor, $paid + 1),
                    'status' => $loan->status,
                    'statusPersetujuan' => $loan->status_persetujuan,
                    'bukti_transfer' => $loan->buktiTransferUrl(),
                    'denda' => (int) $loan->denda,
                    'bukti_potongan' => $loan->bukti_potongan ? $loan->buktiPotonganUrl() : null,
                    'keterangan' => $loan->keterangan,
                    'metodePencairan' => $loan->metode_pencairan,
                    'nomorAkunPencairan' => $loan->nomor_akun_pencairan,
                    'namaPenyediaPencairan' => $loan->nama_penyedia_pencairan,
                ];
            });

        $anggota = AnggotaKoperasi::orderBy('nama', 'asc')->get();
        $totalPinjaman = (int) Pinjaman::sum('nominal_pinjaman');
        $pinjamanAktifCount = Pinjaman::where('status', 'Aktif')->count();
        $pinjamanMenunggakCount = Pinjaman::where('status', 'Menunggak')->count();
        $pinjamanLunasCount = Pinjaman::where('status', 'Lunas')->count();

        return view('koperasi.pinjaman', compact(
            'loans',
            'anggota',
            'totalPinjaman',
            'pinjamanAktifCount',
            'pinjamanMenunggakCount',
            'pinjamanLunasCount'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggota_koperasi,id',
            'nominal_pinjaman' => 'required|integer|min:1000',
            'tenor' => 'required|integer|min:1|max:360',
            'tanggal_pengajuan' => 'required|date',
            'status' => 'nullable|in:Aktif,Menunggak,Lunas',
            'jumlah_cicilan_dibayar' => 'nullable|integer|min:0',
            'metode_pencairan' => MetodePencairan::validationRule(),
            'nomor_akun_pencairan' => ['required', 'string', 'max:50', 'regex:/^[0-9+]{8,20}$/'],
            'nama_penyedia_pencairan' => ['nullable', 'required_if:metode_pencairan,Bank,Lainnya', 'string', 'max:100'],
        ]);

        // Kategori bunga mengikuti status verifikasi, bukan pilihan di form.
        $data['kategori_debitur'] = AnggotaKoperasi::findOrFail($data['anggota_id'])->kategoriBunga();

        if ($data['metode_pencairan'] === 'Bank') {
            $anggotaBank = AnggotaKoperasi::with('user')->find($data['anggota_id']);
            $errorRekening = BankPencairan::validationError(
                $data['nama_penyedia_pencairan'] ?? null,
                $data['nomor_akun_pencairan'] ?? null,
                $anggotaBank?->user->nama_bank ?? null,
                $anggotaBank?->user->no_rekening ?? null
            );

            if ($errorRekening) {
                return redirect()->back()->withInput()->withErrors(['nama_penyedia_pencairan' => $errorRekening]);
            }

            $data['nama_penyedia_pencairan'] = BankPencairan::normalize($data['nama_penyedia_pencairan']);
        }

        if (PinjamanEligibilityService::memilikiUtangAktif((int) $data['anggota_id'])) {
            return redirect()->back()->withInput()->with('error', PinjamanEligibilityService::pesanUtangAktif());
        }

        $limit = PengaturanBunga::limitUntuk($data['kategori_debitur']);
        if ($limit > 0 && (int) $data['nominal_pinjaman'] > $limit) {
            return redirect()->back()->withInput()
                ->with('error', 'Nominal pinjaman melebihi limit Rp' . number_format($limit, 0, ',', '.') . " untuk kategori {$data['kategori_debitur']}.");
        }

        $status = $data['status'] ?? 'Aktif';
        $tenor = (int) $data['tenor'];
        $persen = PengaturanBunga::persenUntuk($data['kategori_debitur']);
        $totalBunga = (int) round($data['nominal_pinjaman'] * ($persen / 100) * $tenor);
        $dibayar = min($tenor, (int) ($data['jumlah_cicilan_dibayar'] ?? 0));
        if ($status === 'Lunas') {
            $dibayar = $tenor;
        }
        $sisa = ($status === 'Lunas') ? 0 : round($data['nominal_pinjaman'] * (($tenor - $dibayar) / $tenor));

        $pinjaman = DB::transaction(function () use ($data, $tenor, $persen, $totalBunga, $dibayar, $sisa, $status) {
            $pinjaman = Pinjaman::create([
                'anggota_id' => $data['anggota_id'],
                'nominal_pinjaman' => $data['nominal_pinjaman'],
                'tenor' => $tenor,
                'kategori_debitur' => $data['kategori_debitur'],
                'persentase_bunga' => $persen,
                'total_bunga' => $totalBunga,
                'jumlah_cicilan_dibayar' => $dibayar,
                'sisa_pinjaman' => $sisa + ($status === 'Lunas' ? 0 : $totalBunga),
                'tanggal_pengajuan' => $data['tanggal_pengajuan'],
                'status' => $status,
                'status_persetujuan' => 'Disetujui',
                'metode_pencairan' => $data['metode_pencairan'],
                'nomor_akun_pencairan' => $data['nomor_akun_pencairan'],
                'nama_penyedia_pencairan' => $data['nama_penyedia_pencairan'] ?? null,
                'dibuat_oleh' => auth()->id(),
            ]);

            LedgerService::catatPencairanPinjaman($pinjaman);
            return $pinjaman;
        });

        AuditService::catat('tambah_pinjaman', $pinjaman, null, $pinjaman->toArray(), 'Admin menambahkan pinjaman #' . $pinjaman->id . '.');

        return redirect()->route('koperasi.pinjaman.index')->with('success', 'Pengajuan pinjaman berhasil disimpan ke database.');
    }

    public function acc(Request $request, Pinjaman $pinjaman)
    {
        if ($pinjaman->status !== 'Pengajuan') {
            return redirect()->route('koperasi.pinjaman.index')->with('error', 'Pinjaman ini tidak sedang menunggu persetujuan.');
        }

        if ($request->filled('potongan_admin')) {
            $request->merge(['potongan_admin' => preg_replace('/\D+/', '', (string) $request->input('potongan_admin'))]);
        }

        $data = $request->validate([
            'persen_bunga' => ['required', 'numeric', 'min:0', 'max:100'],
            'alasan_bunga' => ['nullable', 'string', 'max:500'],
            'potongan_admin' => ['nullable', 'integer', 'min:0'],
            'bukti_potongan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $tenor = (int) $pinjaman->tenor;
        $persen = (float) $data['persen_bunga'];
        $potongan = (int) ($data['potongan_admin'] ?? 0);

        // Bunga mengikuti tarif kategori; penyesuaian wajib disertai alasan yang tercatat di log aktivitas.
        $kategoriBunga = $pinjaman->kategori_debitur ?: ($pinjaman->anggota?->kategoriBunga() ?? 'Pegawai');
        $persenDefault = PengaturanBunga::persenUntuk($kategoriBunga);
        $alasanBunga = trim((string) ($data['alasan_bunga'] ?? ''));
        $bungaDisesuaikan = abs($persen - $persenDefault) > 0.0001;
        if ($bungaDisesuaikan && $alasanBunga === '') {
            return redirect()->back()->with('error', 'Bunga ' . $persen . '% berbeda dari tarif kategori ' . $kategoriBunga . ' (' . $persenDefault . '%). Isi alasan penyesuaian bunga.');
        }
        $totalBunga = (int) round($pinjaman->nominal_pinjaman * ($persen / 100) * $tenor);

        if ($potongan > $pinjaman->nominal_pinjaman) {
            return redirect()->back()->with('error', 'Potongan admin tidak boleh melebihi nominal pinjaman.');
        }

        $before = $pinjaman->toArray();
        $buktiPotongan = $request->hasFile('bukti_potongan')
            ? $request->file('bukti_potongan')->store('bukti-potongan', 'local')
            : $pinjaman->bukti_potongan;

        $sudahDiproses = false;
        $alasanGagal = null;
        DB::transaction(function () use ($pinjaman, $persen, $totalBunga, $potongan, $buktiPotongan, $kategoriBunga, &$sudahDiproses, &$alasanGagal) {
            // Kunci baris agar ACC ganda (klik dua kali / dua admin) tidak mencairkan dua kali.
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);
            if ($locked->status !== 'Pengajuan') {
                $sudahDiproses = true;
                return;
            }

            if (PinjamanEligibilityService::memilikiUtangAktif((int) $locked->anggota_id, (int) $locked->id)) {
                $alasanGagal = PinjamanEligibilityService::pesanUtangAktif();
                return;
            }

            $limit = PengaturanBunga::limitUntuk($kategoriBunga);
            if ($limit > 0 && (int) $locked->nominal_pinjaman > $limit) {
                $alasanGagal = 'Nominal pinjaman melebihi limit Rp' . number_format($limit, 0, ',', '.') . " untuk kategori {$kategoriBunga}.";
                return;
            }

            $locked->update([
                'persentase_bunga' => $persen,
                'total_bunga' => $totalBunga,
                'potongan_admin' => $potongan,
                'bukti_potongan' => $buktiPotongan,
                'sisa_pinjaman' => (int) $locked->nominal_pinjaman + $totalBunga,
                'status' => 'Aktif',
                'status_persetujuan' => 'Disetujui',
                'tanggal_pencairan' => now(),
                'diperbarui_oleh' => auth()->id(),
            ]);

            LedgerService::catatPencairanPinjaman($locked->fresh());
        });

        if ($sudahDiproses) {
            return redirect()->route('koperasi.pinjaman.index')->with('error', 'Pinjaman ini sudah diproses oleh admin lain.');
        }

        if ($alasanGagal !== null) {
            return redirect()->route('koperasi.pinjaman.index')->with('error', $alasanGagal);
        }

        AuditService::catat(
            'acc_pinjaman',
            $pinjaman->fresh(),
            $before,
            $pinjaman->fresh()->toArray(),
            'Admin menyetujui pinjaman #' . $pinjaman->id . ' (bunga ' . $persen . '%/bln, potongan Rp' . number_format($potongan, 0, ',', '.') . ').'
                . ($bungaDisesuaikan ? ' Penyesuaian bunga dari tarif ' . $persenDefault . '%: ' . $alasanBunga : '')
        );

        return redirect()->route('koperasi.pinjaman.index')->with('success', 'Pinjaman #' . $pinjaman->id . ' berhasil disetujui dan kini aktif.');
    }

    public function tolak(Request $request, Pinjaman $pinjaman)
    {
        if ($pinjaman->status !== 'Pengajuan') {
            return redirect()->route('koperasi.pinjaman.index')->with('error', 'Pinjaman ini tidak sedang menunggu persetujuan.');
        }

        $data = $request->validate(['alasan' => ['nullable', 'string', 'max:1000']]);
        $before = $pinjaman->toArray();

        $sudahDiproses = false;
        DB::transaction(function () use ($pinjaman, $data, &$sudahDiproses) {
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);
            if ($locked->status !== 'Pengajuan') {
                $sudahDiproses = true;
                return;
            }

            $locked->update([
                'status' => 'Ditolak',
                'status_persetujuan' => 'Ditolak',
                'keterangan' => $data['alasan'] ?? $locked->keterangan,
                'diperbarui_oleh' => auth()->id(),
            ]);
        });

        if ($sudahDiproses) {
            return redirect()->route('koperasi.pinjaman.index')->with('error', 'Pinjaman ini sudah diproses oleh admin lain.');
        }

        AuditService::catat('tolak_pinjaman', $pinjaman->fresh(), $before, $pinjaman->fresh()->toArray(), 'Admin menolak pinjaman #' . $pinjaman->id . '.');

        return redirect()->route('koperasi.pinjaman.index')->with('success', 'Pinjaman #' . $pinjaman->id . ' telah ditolak.');
    }

    public function show(Pinjaman $pinjaman)
    {
        $pinjaman->sinkronDenda();

        return response()->json([
            'id' => $pinjaman->id,
            'formattedId' => 'PJ-' . str_pad((string) $pinjaman->id, 5, '0', STR_PAD_LEFT),
            'memberId' => $pinjaman->anggota->id_anggota ?? 'AGT-' . str_pad((string) $pinjaman->anggota->id, 3, '0', STR_PAD_LEFT),
            'name' => $pinjaman->anggota->nama,
            'date' => $pinjaman->tanggal_pengajuan->format('d M Y'),
            'amount' => (int) $pinjaman->nominal_pinjaman,
            'tenor' => $pinjaman->tenor,
            'paid' => $pinjaman->jumlah_cicilan_dibayar,
            'remaining' => (int) $pinjaman->sisa_pinjaman,
            'denda' => (int) $pinjaman->denda,
            'potongan' => (int) $pinjaman->potongan_admin,
            'buktiPotongan' => $pinjaman->bukti_potongan ? $pinjaman->buktiPotonganUrl() : null,
            'status' => $pinjaman->status,
        ]);
    }

    public function buktiTransfer(Pinjaman $pinjaman)
    {
        $this->authorizeProofAccess($pinjaman);

        $path = (string) $pinjaman->bukti_transfer;
        if (!preg_match('/^[a-z0-9-]+\/[A-Za-z0-9_.-]+$/', $path) || !Storage::disk('local')->exists($path)) {
            abort(404, 'Bukti transfer tidak ditemukan.');
        }

        return Storage::disk('local')->download($path, 'bukti-transfer-pinjaman-' . $pinjaman->id . '.jpg');
    }

    public function buktiPotongan(Pinjaman $pinjaman)
    {
        $this->authorizeProofAccess($pinjaman);

        $path = (string) $pinjaman->bukti_potongan;
        if (!preg_match('/^[a-z0-9-]+\/[A-Za-z0-9_.-]+$/', $path) || !Storage::disk('local')->exists($path)) {
            abort(404, 'Bukti potongan tidak ditemukan.');
        }

        return Storage::disk('local')->download($path, 'bukti-potongan-pinjaman-' . $pinjaman->id . '.jpg');
    }

    private function authorizeProofAccess(Pinjaman $pinjaman): void
    {
        $user = auth()->user();
        $allowedRoles = [
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ADMIN_KOPERASI->value,
            UserRole::ADMIN_PELUNASAN->value,
            UserRole::PENGAWAS_KOPERASI->value,
        ];

        if (!$user || (!in_array($user->role, $allowedRoles, true) && (!$user->anggota || $user->anggota->id !== $pinjaman->anggota_id))) {
            abort(403);
        }
    }

    public function bayar(Request $request, Pinjaman $pinjaman)
    {
        $data = $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'tipe' => 'nullable|in:cicilan,pelunasan',
            // Nomor cicilan yang dilihat admin saat membuka form: mencegah cicilan yang sama tercatat dua kali.
            'cicilan_ke' => 'nullable|required_unless:tipe,pelunasan|integer|min:1',
            // Setiap pembayaran wajib didukung bukti (sesuai form).
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'cicilan_ke.required_unless' => 'Nomor cicilan tidak terbaca. Muat ulang halaman lalu coba lagi.',
            'bukti_transfer.required' => 'Bukti pembayaran wajib diunggah.',
        ]);

        if ($pinjaman->status === 'Lunas') {
            return redirect()->back()->with('error', 'Pinjaman ini sudah lunas.');
        }

        if (!in_array($pinjaman->status, ['Aktif', 'Menunggak'], true)) {
            return redirect()->back()->with('error', 'Pembayaran hanya dapat dicatat untuk pinjaman berstatus Aktif atau Menunggak.');
        }

        $buktiPath = $request->file('bukti_transfer')->store('bukti-pembayaran', 'local');

        $tipe = $data['tipe'] ?? 'cicilan';
        $errorMsg = null;

        if ($tipe === 'pelunasan') {
            DB::transaction(function () use ($pinjaman, $buktiPath, $data, &$errorMsg) {
                $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);
                // Periksa ulang di dalam kunci: permintaan bersamaan tidak boleh melunasi dua kali.
                if (!in_array($locked->status, ['Aktif', 'Menunggak'], true) || (int) $locked->sisa_pinjaman <= 0) {
                    $errorMsg = 'Pinjaman ini sudah lunas atau tidak lagi dapat menerima pembayaran.';
                    return;
                }

                $before = $locked->toArray();
                $dibayar = (int) $locked->sisa_pinjaman;
                $denda = min((int) $locked->denda, $dibayar);

                $locked->update([
                    'jumlah_cicilan_dibayar' => $locked->tenor,
                    'sisa_pinjaman' => 0,
                    'denda' => 0,
                    'status' => 'Lunas',
                    'tanggal_pelunasan' => now()->toDateString(),
                    'bukti_transfer' => $buktiPath,
                    'diperbarui_oleh' => auth()->id(),
                ]);

                LedgerService::catatPembayaranPinjaman($locked, $dibayar - $denda, $denda, $data['tanggal_pembayaran'], $buktiPath, 'Pelunasan dipercepat pinjaman #' . $locked->id . '.');
                AuditService::catat('pelunasan_pinjaman', $locked->fresh(), $before, $locked->fresh()->toArray(), 'Admin mencatat pelunasan dipercepat pinjaman #' . $locked->id . '.');
            });

            if ($errorMsg) {
                Storage::disk('local')->delete($buktiPath);
                return redirect()->back()->with('error', $errorMsg);
            }

            return redirect()->route('koperasi.pinjaman.index')
                ->with('success', 'Pelunasan dipercepat berhasil dicatat. Pinjaman #' . $pinjaman->id . ' telah lunas.');
        }

        DB::transaction(function () use ($pinjaman, $buktiPath, $data, &$errorMsg) {
            $locked = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            if (!in_array($locked->status, ['Aktif', 'Menunggak'], true)) {
                $errorMsg = 'Pinjaman ini sudah lunas atau tidak lagi dapat menerima pembayaran.';
                return;
            }

            $remainingMonths = $locked->tenor - $locked->jumlah_cicilan_dibayar;

            if ($remainingMonths <= 0) {
                $errorMsg = 'Semua cicilan sudah dibayar.';
                return;
            }

            $cicilanBerikutnya = (int) $locked->jumlah_cicilan_dibayar + 1;
            if ((int) $data['cicilan_ke'] !== $cicilanBerikutnya) {
                $errorMsg = 'Cicilan ke-' . (int) $data['cicilan_ke'] . ' sudah tercatat sebelumnya (kemungkinan dikirim dua kali). '
                    . 'Cicilan berikutnya adalah ke-' . $cicilanBerikutnya . '. Muat ulang halaman sebelum mencatat pembayaran lagi.';
                return;
            }

            // Sisa pinjaman sudah termasuk denda berjalan. Cicilan pokok+bunga dihitung tanpa denda,
            // lalu denda yang tertagih ikut dibayar sehingga benar-benar keluar dari sisa pinjaman.
            $denda = (int) $locked->denda;
            $nominalCicilan = (int) round(($locked->sisa_pinjaman - $denda) / $remainingMonths);
            $newDibayar = $cicilanBerikutnya;
            $newSisa = max(0, (int) $locked->sisa_pinjaman - $nominalCicilan - $denda);
            $newStatus = ($newDibayar >= $locked->tenor || $newSisa <= 0) ? 'Lunas' : 'Aktif';
            $before = $locked->toArray();

            $locked->update([
                'jumlah_cicilan_dibayar' => $newDibayar,
                'sisa_pinjaman' => $newStatus === 'Lunas' ? 0 : $newSisa,
                'denda' => 0,
                'status' => $newStatus,
                'tanggal_pelunasan' => $newStatus === 'Lunas' ? now()->toDateString() : $locked->tanggal_pelunasan,
                'bukti_transfer' => $buktiPath,
                'diperbarui_oleh' => auth()->id(),
            ]);

            LedgerService::catatPembayaranPinjaman(
                $locked,
                $newStatus === 'Lunas' ? (int) $before['sisa_pinjaman'] - $denda : $nominalCicilan,
                $denda,
                $data['tanggal_pembayaran'],
                $buktiPath,
                'Cicilan ke-' . $newDibayar . ' pinjaman #' . $locked->id . '.'
            );

            // Bila masih ada keterlambatan bulan lain, status Menunggak & denda dihitung ulang.
            $locked->fresh()->sinkronDenda();

            AuditService::catat('bayar_cicilan_pinjaman', $locked->fresh(), $before, $locked->fresh()->toArray(), 'Admin mencatat pembayaran cicilan ke-' . $newDibayar . ' pinjaman #' . $locked->id . '.');
        });

        if ($errorMsg) {
            Storage::disk('local')->delete($buktiPath);
            return redirect()->back()->with('error', $errorMsg);
        }

        return redirect()->back()->with('success', 'Pembayaran cicilan berhasil dikonfirmasi.');
    }

    public function kirimNotifikasi(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pinjaman->load(['anggota.user']);
        $targetEmail = $pinjaman->anggota->user->email ?? null;

        if (empty($targetEmail) || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat email anggota tidak ditemukan atau belum terdaftar di sistem.',
            ], 422);
        }

        $tenor = (int) $pinjaman->tenor;
        $paid = (int) $pinjaman->jumlah_cicilan_dibayar;
        $remainingMonths = max(0, $tenor - $paid);
        $remaining = (int) $pinjaman->sisa_pinjaman;
        $nominalCicilan = $remainingMonths > 0 ? (int) round($remaining / $remainingMonths) : $remaining;
        $cicilanKe = min($tenor, $paid + 1);

        try {
            Mail::to($targetEmail)->send(new NotifikasiTagihanPinjamanMail($pinjaman, $nominalCicilan, $cicilanKe, $validated['catatan'] ?? null));

            return response()->json([
                'success' => true,
                'message' => 'Email pengingat pembayaran berhasil dikirim ke ' . $targetEmail,
                'email' => $targetEmail,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email pengingat.',
            ], 500);
        }
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');
        $sheet->fromArray([
            ['id_anggota', 'nominal_pinjaman', 'tenor', 'tanggal_pengajuan'],
            ['AGT-001', 10000000, 12, '2026-09-10'],
        ], null, 'A1');
        foreach (['A' => 20, 'B' => 22, 'C' => 12, 'D' => 22] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), 'template_import_pinjaman.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function export()
    {
        return PinjamanExport::download();
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120']]);

        try {
            $importer = new PinjamanImport();
            $importer->import($request->file('file')->getRealPath());

            return redirect()->route('koperasi.pinjaman.index')->with('success', 'Data pinjaman berhasil diimport dari Excel.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('koperasi.pinjaman.index')->with('error', 'Import gagal. Pastikan format Excel valid.');
        }
    }
}
