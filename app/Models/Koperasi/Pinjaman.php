<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    protected $fillable = [
        'anggota_id',
        'nominal_pinjaman',
        'tenor',
        'kategori_debitur',
        'persentase_bunga',
        'total_bunga',
        'denda',
        'potongan_admin',
        'bukti_potongan',
        'jumlah_cicilan_dibayar',
        'sisa_pinjaman',
        'tanggal_pengajuan',
        'tanggal_pelunasan',
        'bukti_transfer',
        'status',
        'status_persetujuan',
        'keterangan',
        'tanggal_pencairan',
        'dibatalkan_pada',
        'alasan_pembatalan',
        'dibuat_oleh',
        'diperbarui_oleh',
        'metode_pencairan',
        'nomor_akun_pencairan',
        'nama_penyedia_pencairan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_pelunasan' => 'date',
        'tanggal_pencairan' => 'datetime',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaKoperasi::class, 'anggota_id');
    }

    public function pembayaranCicilan(): HasMany
    {
        return $this->hasMany(PembayaranCicilan::class, 'pinjaman_id');
    }

    public function buktiTransferUrl(): ?string
    {
        return $this->bukti_transfer ? route('koperasi.pinjaman.bukti-transfer', $this) : null;
    }

    public function buktiPotonganUrl(): ?string
    {
        return $this->bukti_potongan ? route('koperasi.pinjaman.bukti-potongan', $this) : null;
    }

    public function hitungDenda(): int
    {
        if (!in_array($this->status, ['Aktif', 'Menunggak'], true)) {
            return 0;
        }

        $persen = PengaturanBunga::dendaPersenUntuk($this->kategori_debitur ?? 'Pegawai');
        if ($persen <= 0) {
            return 0;
        }

        // Jatuh tempo dihitung dari tanggal pencairan (ACC), bukan tanggal pengajuan, supaya
        // lamanya proses persetujuan tidak membuat anggota langsung terkena denda.
        $jatuhTempo = \Carbon\Carbon::parse($this->tanggal_pencairan ?? $this->tanggal_pengajuan)
            ->addMonths($this->jumlah_cicilan_dibayar + 1);

        $bulanTelat = (int) floor($jatuhTempo->startOfDay()->diffInMonths(now()->startOfDay(), false));

        if ($bulanTelat <= 0) {
            return 0;
        }

        $remainingMonths = max(1, $this->tenor - $this->jumlah_cicilan_dibayar);
        $cicilan = round(($this->sisa_pinjaman - $this->denda) / $remainingMonths);

        return (int) ($bulanTelat * round($cicilan * ($persen / 100)));
    }

    public function sinkronDenda(): void
    {
        if (!in_array($this->status, ['Aktif', 'Menunggak'], true)) {
            return;
        }

        \Illuminate\Support\Facades\DB::transaction(function () {
            $locked = self::lockForUpdate()->find($this->id);
            if (!$locked || !in_array($locked->status, ['Aktif', 'Menunggak'], true)) {
                return;
            }

            $dendaBaru = $locked->hitungDenda();
            $statusBaru = $dendaBaru > 0 ? 'Menunggak' : 'Aktif';

            if ($dendaBaru === (int) $locked->denda && $statusBaru === $locked->status) {
                return;
            }

            $this->setRawAttributes($locked->getAttributes(), true);
            $this->update([
                'denda' => $dendaBaru,
                'sisa_pinjaman' => max(0, ($locked->sisa_pinjaman - $locked->denda) + $dendaBaru),
                'status' => $statusBaru,
            ]);
        });
    }
}
