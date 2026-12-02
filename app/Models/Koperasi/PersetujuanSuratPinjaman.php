<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersetujuanSuratPinjaman extends Model
{
    protected $table = 'persetujuan_surat_pinjaman';

    protected $fillable = [
        'surat_id',
        'user_id',
        'disetujui_at',
        'ip_address',
    ];

    protected $casts = [
        'disetujui_at' => 'datetime',
    ];

    public function surat(): BelongsTo
    {
        return $this->belongsTo(SuratKetentuanPinjaman::class, 'surat_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
