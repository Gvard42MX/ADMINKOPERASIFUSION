<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('otp_verifications')) {
            Schema::create('otp_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('email')->index();
                $table->string('code');
                $table->string('type');
                $table->timestamp('expires_at');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('anggota_koperasi')) {
            Schema::create('anggota_koperasi', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('id_anggota')->unique()->nullable();
                $table->string('nama');
                $table->string('nik', 16)->nullable()->unique();
                $table->string('no_hp')->nullable();
                $table->date('tanggal_join')->nullable();
                $table->bigInteger('simpanan_pokok')->default(0);
                $table->bigInteger('simpanan_wajib')->default(0);
                $table->bigInteger('simpanan_sukarela')->default(0);
                $table->bigInteger('total_saldo')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('transaksi_simpanan')) {
            Schema::create('transaksi_simpanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('anggota_id')->constrained('anggota_koperasi')->cascadeOnDelete();
                $table->string('jenis_simpanan');
                $table->string('arah', 10)->default('MASUK');
                $table->bigInteger('nominal');
                $table->string('status')->default('Aktif');
                $table->date('tanggal_transaksi');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pengaturan_bunga')) {
            Schema::create('pengaturan_bunga', function (Blueprint $table) {
                $table->id();
                $table->string('kategori')->unique();
                $table->decimal('persen_bunga', 6, 3);
                $table->bigInteger('limit_nominal')->default(0);
                $table->decimal('denda_persen', 6, 3)->default(0);
                $table->timestamps();
            });

            DB::table('pengaturan_bunga')->insertOrIgnore([
                ['kategori' => 'Pegawai', 'persen_bunga' => 0.750, 'limit_nominal' => 0, 'denda_persen' => 0, 'created_at' => now(), 'updated_at' => now()],
                ['kategori' => 'Umum', 'persen_bunga' => 1.250, 'limit_nominal' => 0, 'denda_persen' => 0, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (!Schema::hasTable('pinjaman')) {
            Schema::create('pinjaman', function (Blueprint $table) {
                $table->id();
                $table->foreignId('anggota_id')->constrained('anggota_koperasi')->cascadeOnDelete();
                $table->bigInteger('nominal_pinjaman');
                $table->integer('tenor');
                $table->string('kategori_debitur')->default('Pegawai');
                $table->decimal('persentase_bunga', 6, 3)->default(0);
                $table->bigInteger('total_bunga')->default(0);
                $table->bigInteger('denda')->default(0);
                $table->bigInteger('potongan_admin')->default(0);
                $table->string('bukti_potongan')->nullable();
                $table->integer('jumlah_cicilan_dibayar')->default(0);
                $table->bigInteger('sisa_pinjaman');
                $table->date('tanggal_pengajuan');
                $table->date('tanggal_pelunasan')->nullable();
                $table->string('bukti_transfer')->nullable();
                $table->string('status');
                $table->string('status_persetujuan')->default('Menunggu');
                $table->text('keterangan')->nullable();
                $table->timestamp('tanggal_pencairan')->nullable();
                $table->timestamp('dibatalkan_pada')->nullable();
                $table->text('alasan_pembatalan')->nullable();
                $table->string('metode_pencairan', 30)->nullable();
                $table->string('nomor_akun_pencairan', 50)->nullable();
                $table->string('nama_penyedia_pencairan', 100)->nullable();
                $table->foreignUuid('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignUuid('diperbarui_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pembayaran_cicilan')) {
            Schema::create('pembayaran_cicilan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pinjaman_id')->constrained('pinjaman')->restrictOnDelete();
                $table->date('tanggal_pembayaran');
                $table->unsignedBigInteger('nominal_pokok');
                $table->unsignedBigInteger('denda')->default(0);
                $table->string('metode_pembayaran', 30)->default('Tunai');
                $table->string('nomor_bukti')->unique();
                $table->string('bukti_bayar')->nullable();
                $table->text('keterangan')->nullable();
                $table->foreignUuid('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('transaksi_kas_usaha')) {
            Schema::create('transaksi_kas_usaha', function (Blueprint $table) {
                $table->id();
                $table->dateTime('tanggal');
                $table->string('jenis_transaksi');
                $table->string('keterangan');
                $table->bigInteger('nominal');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('jurnal_keuangan')) {
            Schema::create('jurnal_keuangan', function (Blueprint $table) {
                $table->id();
                $table->dateTime('tanggal');
                $table->string('jenis');
                $table->string('arah', 12);
                $table->unsignedBigInteger('nominal');
                $table->string('referensi_tipe')->nullable();
                $table->unsignedBigInteger('referensi_id')->nullable();
                $table->string('nomor_bukti')->nullable()->index();
                $table->text('keterangan')->nullable();
                $table->foreignId('anggota_id')->nullable()->constrained('anggota_koperasi')->nullOnDelete();
                $table->foreignUuid('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['referensi_tipe', 'referensi_id']);
            });
        }

        if (!Schema::hasTable('surat_ketentuan_pinjaman')) {
            Schema::create('surat_ketentuan_pinjaman', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('nomor_dokumen')->nullable();
                $table->string('versi')->nullable();
                $table->string('file_path');
                $table->string('nama_file_asli')->nullable();
                $table->string('mime_type')->nullable();
                $table->boolean('is_aktif')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->foreignUuid('diunggah_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['is_aktif', 'published_at']);
            });
        }

        if (!Schema::hasTable('persetujuan_surat_pinjaman')) {
            Schema::create('persetujuan_surat_pinjaman', function (Blueprint $table) {
                $table->id();
                $table->foreignId('surat_id')->constrained('surat_ketentuan_pinjaman')->cascadeOnDelete();
                $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamp('disetujui_at');
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
                $table->unique(['surat_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('pengajuan_verifikasi')) {
            Schema::create('pengajuan_verifikasi', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('jenis', 20);
                $table->string('file_path');
                $table->string('nama_file_asli')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status', 20)->default('Menunggu');
                $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
                $table->index(['status', 'jenis']);
                $table->index('user_id');
            });
        }

        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('aktivitas')->index();
                $table->text('deskripsi')->nullable();
                $table->json('data_sebelum')->nullable();
                $table->json('data_sesudah')->nullable();
                $table->string('subject_type')->nullable();
                $table->string('subject_id', 64)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
                $table->index(['subject_type', 'subject_id']);
            });
        }

        if (!Schema::hasTable('koperasi_audit_logs')) {
            Schema::create('koperasi_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('aksi');
                $table->string('subjek_tipe');
                $table->string('subjek_id', 64);
                $table->json('data_sebelum')->nullable();
                $table->json('data_sesudah')->nullable();
                $table->ipAddress('ip_address')->nullable();
                $table->timestamps();
                $table->index(['subjek_tipe', 'subjek_id']);
            });
        }

        if (!Schema::hasTable('koperasi_api_access_tokens')) {
            Schema::create('koperasi_api_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('name')->default('frontend');
                $table->string('token_hash', 64)->unique();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'koperasi_api_access_tokens',
            'koperasi_audit_logs',
            'activity_logs',
            'pengajuan_verifikasi',
            'persetujuan_surat_pinjaman',
            'surat_ketentuan_pinjaman',
            'jurnal_keuangan',
            'transaksi_kas_usaha',
            'pembayaran_cicilan',
            'pinjaman',
            'pengaturan_bunga',
            'transaksi_simpanan',
            'anggota_koperasi',
            'otp_verifications',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
