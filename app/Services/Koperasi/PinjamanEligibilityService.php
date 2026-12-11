<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\PersetujuanSuratPinjaman;
use App\Models\Koperasi\Pinjaman;
use App\Models\Koperasi\SuratKetentuanPinjaman;
use App\Models\User;

class PinjamanEligibilityService
{
    public static function utangAktif(int $anggotaId, ?int $excludePinjamanId = null): ?Pinjaman
    {
        return Pinjaman::where('anggota_id', $anggotaId)
            ->when($excludePinjamanId !== null, fn ($q) => $q->where('id', '!=', $excludePinjamanId))
            ->where('sisa_pinjaman', '>', 0)
            ->where(function ($query) {
                $query->whereIn('status', ['Aktif', 'Menunggak', 'Pengajuan'])
                    ->orWhere('status_persetujuan', 'Disetujui');
            })
            ->whereNotIn('status', ['Lunas', 'Ditolak', 'Dibatalkan'])
            ->whereNotIn('status_persetujuan', ['Ditolak'])
            ->orderByDesc('id')
            ->first();
    }

    public static function memilikiUtangAktif(int $anggotaId, ?int $excludePinjamanId = null): bool
    {
        return self::utangAktif($anggotaId, $excludePinjamanId) !== null;
    }

    public static function pesanUtangAktif(): string
    {
        return 'Pengajuan pinjaman tidak dapat dibuat karena Anda masih memiliki utang yang belum lunas. Selesaikan atau lunasi pinjaman terlebih dahulu.';
    }

    public static function suratAktif(): ?SuratKetentuanPinjaman
    {
        return SuratKetentuanPinjaman::where('is_aktif', true)
            ->latest('published_at')
            ->latest('id')
            ->first();
    }

    public static function suratDisetujui(?User $user, ?SuratKetentuanPinjaman $surat = null): bool
    {
        if (!$user) {
            return false;
        }

        $surat ??= self::suratAktif();

        if (!$surat) {
            return false;
        }

        return PersetujuanSuratPinjaman::where('surat_id', $surat->id)
            ->where('user_id', $user->id)
            ->exists();
    }

    public static function alasanPengajuanDiblokir(int $anggotaId, ?User $user): ?string
    {
        if (self::memilikiUtangAktif($anggotaId)) {
            return self::pesanUtangAktif();
        }

        if (!self::suratAktif()) {
            return 'Surat ketentuan pinjaman dari yayasan belum tersedia. Hubungi admin untuk mengunggah dokumen resminya.';
        }

        if (!self::suratDisetujui($user)) {
            return 'Anda wajib membaca dan menyetujui surat ketentuan pinjaman dari yayasan terlebih dahulu.';
        }

        return null;
    }
}
