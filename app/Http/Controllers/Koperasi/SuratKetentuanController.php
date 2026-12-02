<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PersetujuanSuratPinjaman;
use App\Models\Koperasi\SuratKetentuanPinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\PinjamanEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratKetentuanController extends Controller
{
    public function adminIndex()
    {
        $dokumen = SuratKetentuanPinjaman::with('uploader')
            ->withCount('persetujuan')
            ->latest('is_aktif')
            ->latest('published_at')
            ->latest('id')
            ->get();

        return view('koperasi.surat-ketentuan.index', compact('dokumen'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'versi' => ['nullable', 'string', 'max:50'],
            'dokumen' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('dokumen');
        $path = $file->store('surat-ketentuan', 'local');

        $surat = DB::transaction(function () use ($data, $file, $path) {
            SuratKetentuanPinjaman::where('is_aktif', true)->update(['is_aktif' => false]);

            return SuratKetentuanPinjaman::create([
                'judul' => $data['judul'],
                'nomor_dokumen' => $data['nomor_dokumen'] ?? null,
                'versi' => $data['versi'] ?? null,
                'file_path' => $path,
                'nama_file_asli' => preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $file->getClientOriginalName()),
                'mime_type' => $file->getMimeType(),
                'is_aktif' => true,
                'published_at' => now(),
                'diunggah_oleh' => auth()->id(),
            ]);
        });

        AuditService::catat('unggah_surat_ketentuan_pinjaman', $surat, null, $surat->toArray(), 'Admin mengunggah dan mengaktifkan surat ketentuan pinjaman #' . $surat->id . '.');

        return redirect()->route('koperasi.surat-ketentuan.index')
            ->with('success', 'Surat ketentuan pinjaman berhasil diunggah dan diaktifkan.');
    }

    public function aktifkan(SuratKetentuanPinjaman $surat)
    {
        $before = $surat->toArray();

        DB::transaction(function () use ($surat) {
            SuratKetentuanPinjaman::where('is_aktif', true)->update(['is_aktif' => false]);
            $surat->update(['is_aktif' => true, 'published_at' => now()]);
        });

        AuditService::catat('aktifkan_surat_ketentuan_pinjaman', $surat->fresh(), $before, $surat->fresh()->toArray(), 'Admin mengaktifkan surat ketentuan pinjaman #' . $surat->id . '.');

        return redirect()->route('koperasi.surat-ketentuan.index')->with('success', 'Dokumen berhasil diaktifkan.');
    }

    public function nonaktifkan(SuratKetentuanPinjaman $surat)
    {
        if (!$surat->is_aktif) {
            return redirect()->route('koperasi.surat-ketentuan.index')->with('error', 'Dokumen ini sudah tidak aktif.');
        }

        $before = $surat->toArray();
        $surat->update(['is_aktif' => false]);

        AuditService::catat('nonaktifkan_surat_ketentuan_pinjaman', $surat->fresh(), $before, $surat->fresh()->toArray(), 'Admin menonaktifkan surat ketentuan pinjaman #' . $surat->id . '.');

        return redirect()->route('koperasi.surat-ketentuan.index')->with('error', 'Dokumen dinonaktifkan.');
    }

    public function unduhAdmin(SuratKetentuanPinjaman $surat)
    {
        return $this->unduh($surat);
    }

    public function memberIndex()
    {
        $surat = PinjamanEligibilityService::suratAktif();
        $disetujui = PinjamanEligibilityService::suratDisetujui(auth()->user(), $surat);
        $persetujuan = $surat
            ? PersetujuanSuratPinjaman::where('surat_id', $surat->id)->where('user_id', auth()->id())->first()
            : null;

        return view('koperasi.customer.surat-ketentuan', compact('surat', 'disetujui', 'persetujuan'));
    }

    public function setujui(Request $request)
    {
        $surat = PinjamanEligibilityService::suratAktif();
        if (!$surat) {
            return redirect()->route('koperasi.member.surat-ketentuan')->with('error', 'Surat ketentuan pinjaman belum tersedia.');
        }

        $request->validate(['konfirmasi' => ['required', 'accepted']]);

        $persetujuan = PersetujuanSuratPinjaman::firstOrCreate(
            ['surat_id' => $surat->id, 'user_id' => auth()->id()],
            ['disetujui_at' => now(), 'ip_address' => $request->ip()]
        );

        AuditService::catat('setujui_surat_ketentuan_pinjaman', $persetujuan, null, $persetujuan->toArray(), 'Anggota menyetujui surat ketentuan pinjaman #' . $surat->id . '.');

        return redirect()->route('koperasi.member.pinjaman')->with('success', 'Surat ketentuan pinjaman berhasil disetujui. Anda dapat mengajukan pinjaman.');
    }

    public function unduhMember()
    {
        $surat = PinjamanEligibilityService::suratAktif();
        if (!$surat) {
            abort(404, 'Surat ketentuan pinjaman belum tersedia.');
        }

        return $this->unduh($surat);
    }

    private function unduh(SuratKetentuanPinjaman $surat)
    {
        if (!preg_match('/^[a-z0-9-]+\/[A-Za-z0-9_.-]+$/', (string) $surat->file_path) || !Storage::disk('local')->exists($surat->file_path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $nama = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) ($surat->nama_file_asli ?: 'surat-ketentuan-pinjaman'));

        return Storage::disk('local')->download($surat->file_path, $nama);
    }
}
