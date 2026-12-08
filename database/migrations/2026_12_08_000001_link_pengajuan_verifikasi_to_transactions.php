<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menautkan pengajuan verifikasi ke transaksi yang diverifikasi:
 * - setoran simpanan anggota menunggu persetujuan admin sebelum saldo bertambah;
 * - bukti pembayaran cicilan tertaut ke pinjamannya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_verifikasi', function (Blueprint $table) {
            if (!Schema::hasColumn('pengajuan_verifikasi', 'transaksi_simpanan_id')) {
                $table->foreignId('transaksi_simpanan_id')->nullable()->after('user_id')
                    ->constrained('transaksi_simpanan')->nullOnDelete();
            }
            if (!Schema::hasColumn('pengajuan_verifikasi', 'pinjaman_id')) {
                $table->foreignId('pinjaman_id')->nullable()->after('transaksi_simpanan_id')
                    ->constrained('pinjaman')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_verifikasi', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan_verifikasi', 'pinjaman_id')) {
                $table->dropConstrainedForeignId('pinjaman_id');
            }
            if (Schema::hasColumn('pengajuan_verifikasi', 'transaksi_simpanan_id')) {
                $table->dropConstrainedForeignId('transaksi_simpanan_id');
            }
        });
    }
};
