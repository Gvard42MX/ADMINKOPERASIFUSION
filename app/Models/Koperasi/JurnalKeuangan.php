<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JurnalKeuangan extends Model
{
    protected $table = 'jurnal_keuangan';

    protected $fillable = [
        'tanggal',
        'jenis',
        'arah',
        'nominal',
        'referensi_tipe',
        'referensi_id',
        'nomor_bukti',
        'keterangan',
        'anggota_id',
        'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaKoperasi::class, 'anggota_id');
    }
}
