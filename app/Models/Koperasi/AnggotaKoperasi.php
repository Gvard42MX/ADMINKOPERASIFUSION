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
    ];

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
