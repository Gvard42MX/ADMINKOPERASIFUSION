<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PengaturanBunga;
use App\Services\Koperasi\AuditService;
use Illuminate\Http\Request;

class PengaturanBungaController extends Controller
{
    public function index()
    {
        $pengaturan = PengaturanBunga::orderBy('id')->get();
        return view('koperasi.pengaturan-bunga', compact('pengaturan'));
    }

    public function update(Request $request, PengaturanBunga $pengaturan)
    {
        $data = $request->validate([
            'persen_bunga' => ['required', 'numeric', 'min:0', 'max:100'],
            'limit_nominal' => ['nullable', 'integer', 'min:0'],
            'denda_persen' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $before = $pengaturan->toArray();
        $pengaturan->update([
            'persen_bunga' => $data['persen_bunga'],
            'limit_nominal' => (int) ($data['limit_nominal'] ?? 0),
            'denda_persen' => (float) ($data['denda_persen'] ?? 0),
        ]);

        AuditService::catat(
            'ubah_pengaturan_bunga',
            $pengaturan->fresh(),
            $before,
            $pengaturan->fresh()->toArray(),
            'Admin mengubah pengaturan (bunga/limit/denda) kategori ' . $pengaturan->kategori . '.'
        );

        return redirect()->route('koperasi.pengaturan-bunga.index')
            ->with('success', 'Pengaturan kategori ' . $pengaturan->kategori . ' berhasil diperbarui.');
    }
}
