<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnggotaKoperasi extends Model
{
    protected $table = 'anggota_koperasi';

    protected $fillable = [
        'user_id',
        'id_anggota',
        'jenis_keanggotaan',
        'kode_anggota',
        'diverifikasi_at',
        'diverifikasi_oleh',
        'nama',
        'no_hp',
        'nik',
        'tanggal_join',
        'simpanan_pokok',
        'simpanan_wajib',
        'simpanan_sukarela',
        'total_saldo',
    ];

    protected $casts = [
        'tanggal_join' => 'date',
        'diverifikasi_at' => 'datetime',
    ];

    public const JENIS_ANGGOTA = 'anggota';
    public const JENIS_UMUM = 'umum';

    public function isAnggota(): bool
    {
        return $this->jenis_keanggotaan === self::JENIS_ANGGOTA;
    }

    /**
     * Kategori pengaturan bunga: anggota terverifikasi memakai tarif "Pegawai" (anggota internal).
     */
    public function kategoriBunga(): string
    {
        return $this->isAnggota() ? 'Pegawai' : 'Umum';
    }

    /**
     * Jadikan anggota terverifikasi dan beri kode unik.
     */
    public function verifikasi(?string $adminId = null): void
    {
        $this->update([
            'jenis_keanggotaan' => self::JENIS_ANGGOTA,
            'kode_anggota' => $this->kode_anggota
                ?: sprintf('KPJ-%s-%04d', ($this->tanggal_join ?? now())->format('Y'), $this->id),
            'diverifikasi_at' => now(),
            'diverifikasi_oleh' => $adminId,
        ]);
    }

    public function batalkanVerifikasi(): void
    {
        // Kode tetap disimpan supaya orang yang sama mendapat kode yang sama bila diverifikasi lagi.
        $this->update([
            'jenis_keanggotaan' => self::JENIS_UMUM,
            'diverifikasi_at' => null,
            'diverifikasi_oleh' => null,
        ]);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransaksiSimpanan::class, 'anggota_id');
    }

    public function pinjaman(): HasMany
    {
        return $this->hasMany(Pinjaman::class, 'anggota_id');
    }

    public function jurnalKeuangan(): HasMany
    {
        return $this->hasMany(JurnalKeuangan::class, 'anggota_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
