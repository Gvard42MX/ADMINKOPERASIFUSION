<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratKetentuanPinjaman extends Model
{
    protected $table = 'surat_ketentuan_pinjaman';

    protected $fillable = [
        'judul',
        'nomor_dokumen',
        'versi',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'is_aktif',
        'published_at',
        'diunggah_oleh',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function persetujuan(): HasMany
    {
        return $this->hasMany(PersetujuanSuratPinjaman::class, 'surat_id');
    }

    public function fileUrl(): string
    {
        return route('koperasi.member.surat-ketentuan.unduh');
    }
}
