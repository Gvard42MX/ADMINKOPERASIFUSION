<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\Pinjaman;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Sinkronisasi denda keterlambatan & status Menunggak untuk seluruh pinjaman berjalan.
 *
 * Dijalankan oleh penjadwal harian (koperasi:hitung-denda) dan, sebagai cadangan bila
 * penjadwal belum dipasang di server, sekali per hari saat halaman koperasi dibuka.
 */
class PinjamanDendaService
{
    public static function sinkronSemua(): int
    {
        $count = 0;

        Pinjaman::whereIn('status', ['Aktif', 'Menunggak'])
            ->chunkById(100, function ($loans) use (&$count) {
                foreach ($loans as $loan) {
                    $before = $loan->toArray();
                    $loan->sinkronDenda();

                    if ($loan->wasChanged()) {
                        $count++;

                        AuditService::catat(
                            'denda_otomatis',
                            $loan->fresh(),
                            $before,
                            $loan->fresh()->toArray(),
                            'Denda otomatis diperbarui untuk pinjaman #' . $loan->id . '.'
                        );
                    }
                }
            });

        return $count;
    }

    /**
     * Menjalankan sinkronisasi paling banyak sekali per hari (aman dipanggil di setiap request).
     */
    public static function sinkronHarianJikaPerlu(): void
    {
        $key = 'koperasi:denda-sync:' . now()->toDateString();

        if (!Cache::add($key, true, now()->endOfDay())) {
            return;
        }

        try {
            self::sinkronSemua();
        } catch (\Throwable $e) {
            Cache::forget($key);
            Log::error('Sinkronisasi denda koperasi gagal', ['error' => $e->getMessage()]);
        }
    }
}
