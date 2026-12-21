<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\TransaksiSimpanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * "Simpanan Saya": akun internal (Pembina) bisa mengajukan setoran simpanan dengan akunnya
 * sendiri. Profil anggotanya dibuat otomatis (status Umum) saat setoran pertama dikirim, sehingga
 * tidak perlu mendaftar akun anggota baru. Setoran tetap menunggu verifikasi admin koperasi.
 */
class PembinaSimpananController extends Controller
{
    public function index()
    {
        // Profil anggota baru dibuat saat setoran pertama dikirim, bukan saat halaman dibuka.
        $anggota = auth()->user()->anggota;

        $transaksi = $anggota
            ? $anggota->transactions()->withoutGlobalScope(TransaksiSimpanan::SCOPE_BERLAKU)->latest()->get()
            : collect();

        return view('koperasi.pembina.simpanan-saya', compact('anggota', 'transaksi'));
    }

    /**
     * Mengembalikan profil anggota milik user; membuatnya (status Umum) bila belum ada.
     */
    public static function pastikanAnggota(User $user): AnggotaKoperasi
    {
        if ($user->anggota) {
            return $user->anggota;
        }

        return DB::transaction(function () use ($user) {
            $terakhir = AnggotaKoperasi::whereNotNull('id_anggota')
                ->where('id_anggota', 'like', 'AGT-%')
                ->lockForUpdate()
                ->pluck('id_anggota')
                ->map(fn ($id) => (int) str_replace('AGT-', '', $id))
                ->max();

            $anggota = AnggotaKoperasi::create([
                'user_id' => $user->id,
                'id_anggota' => 'AGT-' . str_pad((string) (($terakhir ?? 0) + 1), 3, '0', STR_PAD_LEFT),
                'jenis_keanggotaan' => AnggotaKoperasi::JENIS_UMUM,
                'nama' => $user->nama_lengkap ?: $user->name,
                'nik' => $user->nik ?: null,
                'no_hp' => $user->no_hp ?: null,
                'tanggal_join' => now()->toDateString(),
                'simpanan_pokok' => 0,
                'simpanan_wajib' => 0,
                'simpanan_sukarela' => 0,
                'total_saldo' => 0,
            ]);

            $user->setRelation('anggota', $anggota);

            return $anggota;
        });
    }
}
