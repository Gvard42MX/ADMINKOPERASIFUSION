<?php

namespace App\Models\Koperasi;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class TransaksiSimpanan extends Model
{
    /** Setoran anggota yang belum / tidak disetujui admin. Tidak memengaruhi saldo maupun laporan. */
    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DITOLAK = 'Ditolak';

    public const SCOPE_BERLAKU = 'berlaku';

    protected $table = 'transaksi_simpanan';

    protected $fillable = [
        'anggota_id',
        'jenis_simpanan',
        'arah',
        'nominal',
        'status',
        'tanggal_transaksi',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
    ];

    protected static function booted(): void
    {
        // Secara default hanya transaksi yang sudah berlaku (bukan menunggu verifikasi / ditolak)
        // yang ikut dalam saldo, total, grafik, laporan, dan export.
        static::addGlobalScope(self::SCOPE_BERLAKU, function (Builder $query) {
            $query->whereNotIn($query->qualifyColumn('status'), [self::STATUS_MENUNGGU, self::STATUS_DITOLAK]);
        });
    }

    /** Query termasuk setoran yang masih menunggu / ditolak (untuk riwayat anggota & verifikasi). */
    public static function termasukMenunggu(): Builder
    {
        return static::withoutGlobalScope(self::SCOPE_BERLAKU);
    }

    /** Ekspresi SUM bersih: setoran (MASUK) positif, penarikan (KELUAR) negatif. */
    public static function nominalBersih(): Expression
    {
        return DB::raw("CASE WHEN arah = 'KELUAR' THEN -nominal ELSE nominal END");
    }

    public function isMenunggu(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaKoperasi::class, 'anggota_id');
    }
}
