<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PersetujuanSuratPinjaman;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\PinjamanEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKetentuanController extends Controller
{
    public function aktif(Request $request)
    {
        $surat = PinjamanEligibilityService::suratAktif();

        if (!$surat) {
            return response()->json(['data' => null, 'disetujui' => false]);
        }

        return response()->json([
            'data' => $surat,
            'disetujui' => PinjamanEligibilityService::suratDisetujui($request->user(), $surat),
        ]);
    }

    public function unduh()
    {
        $surat = PinjamanEligibilityService::suratAktif();
        if (!$surat || !Storage::disk('local')->exists($surat->file_path)) {
            abort(404, 'Surat ketentuan tidak ditemukan.');
        }

        return Storage::disk('local')->download($surat->file_path, $surat->nama_file_asli ?: 'surat-ketentuan.pdf');
    }

    public function setujui(Request $request)
    {
        $surat = PinjamanEligibilityService::suratAktif();
        if (!$surat) {
            return response()->json(['message' => 'Surat ketentuan belum tersedia.'], 404);
        }

        $persetujuan = PersetujuanSuratPinjaman::firstOrCreate(
            ['surat_id' => $surat->id, 'user_id' => $request->user()->id],
            ['disetujui_at' => now(), 'ip_address' => $request->ip()]
        );

        AuditService::catat('setujui_surat_ketentuan_pinjaman', $persetujuan, null, $persetujuan->toArray());

        return response()->json(['data' => $persetujuan]);
    }
}
