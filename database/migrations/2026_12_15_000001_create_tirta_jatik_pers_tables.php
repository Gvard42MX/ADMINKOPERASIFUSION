<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('naskahs')) {
            Schema::create('naskahs', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('sub_judul')->nullable();
                $table->longText('sinopsis');
                $table->string('status')->default('Draf');
                $table->string('foto_sampul')->nullable();
                $table->string('file_naskah')->nullable();
                $table->string('isbn')->nullable();
                $table->longText('catatan_revisi')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('akun_pengguna')) {
            Schema::create('akun_pengguna', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email', 191)->unique();
                $table->string('password');
                $table->string('no_hp')->nullable();
                $table->string('role')->default('penulis');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('profil_penulis')) {
            Schema::create('profil_penulis', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('gelar_depan')->nullable();
                $table->string('name');
                $table->string('gelar_belakang')->nullable();
                $table->string('jenis_kelamin')->nullable();
                $table->string('agama')->nullable();
                $table->string('tempat_lahir')->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->string('nik')->nullable();
                $table->text('alamat_ktp')->nullable();
                $table->string('email')->nullable();
                $table->string('no_hp')->nullable();
                $table->string('nama_kantor')->nullable();
                $table->string('tempat_mengajar')->nullable();
                $table->string('file_ktp')->nullable();
                $table->string('foto_penulis')->nullable();
                $table->boolean('is_self')->default(false);
                $table->string('nama_ktp')->nullable();
                $table->string('no_telepon')->nullable();
                $table->text('alamat_surat')->nullable();
                $table->string('npwp')->nullable();
                $table->string('nama_npwp')->nullable();
                $table->text('alamat_npwp')->nullable();
                $table->string('no_rekening')->nullable();
                $table->string('nama_rekening')->nullable();
                $table->string('nama_bank')->nullable();
                $table->string('cabang_bank')->nullable();
                $table->string('kota_bank')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('penulis')) {
            Schema::create('penulis', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('naskah_id')->nullable()->index();
                $table->string('nama');
                $table->string('email')->nullable();
                $table->integer('urutan')->default(1);
                $table->longText('biodata')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('judul')->nullable();
                $table->string('sub_judul')->nullable();
                $table->string('gambar');
                $table->string('link_url')->nullable();
                $table->string('tombol_teks')->nullable();
                $table->integer('urutan')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('paket_langganan')) {
            Schema::create('paket_langganan', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->decimal('harga', 12, 2);
                $table->integer('durasi_hari')->default(30);
                $table->text('deskripsi')->nullable();
                $table->text('fitur')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('urutan')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('langganan_user')) {
            Schema::create('langganan_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('paket_id')->nullable()->index();
                $table->string('nama_paket');
                $table->decimal('harga', 12, 2);
                $table->string('metode_pembayaran')->default('Transfer Bank');
                $table->string('bukti_pembayaran')->nullable();
                $table->string('status')->default('aktif');
                $table->timestamp('mulai_pada')->nullable();
                $table->timestamp('berakhir_pada')->nullable();
                $table->longText('catatan_admin')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 191)->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('langganan_user');
        Schema::dropIfExists('paket_langganan');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('penulis');
        Schema::dropIfExists('profil_penulis');
        Schema::dropIfExists('akun_pengguna');
        Schema::dropIfExists('naskahs');
    }
};
