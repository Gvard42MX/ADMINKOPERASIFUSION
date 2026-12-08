<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanVerifikasi extends Model
{
    public const JENIS_IDENTITAS = 'Identitas';
    public const JENIS_PEMBAYARAN = 'Pembayaran';
    public const JENIS_SETORAN = 'Setoran';

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK = 'Ditolak';

    protected $table = 'pengajuan_verifikasi';

    protected $fillable = [
        'user_id',
        'transaksi_simpanan_id',
        'pinjaman_id',
        'jenis',
        'file_path',
        'nama_file_asli',
        'keterangan',
        'status',
        'reviewed_by',
        'reviewed_at',
        'catatan_admin',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function fileUrl(): string
    {
        return route('koperasi.verifikasi.unduh', $this);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /** Setoran simpanan yang diverifikasi (termasuk yang masih menunggu). */
    public function transaksiSimpanan(): BelongsTo
    {
        return $this->belongsTo(TransaksiSimpanan::class, 'transaksi_simpanan_id')
            ->withoutGlobalScope(TransaksiSimpanan::SCOPE_BERLAKU);
    }

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id');
    }
}
