<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota_koperasi', function (Blueprint $table) {
            $table->string('jenis_keanggotaan', 20)->default('umum')->after('id_anggota');
            $table->string('kode_anggota', 30)->nullable()->unique()->after('jenis_keanggotaan');
            $table->timestamp('diverifikasi_at')->nullable()->after('kode_anggota');
            $table->string('diverifikasi_oleh', 36)->nullable()->after('diverifikasi_at');
        });

        // Data yang sudah ada dianggap anggota terverifikasi agar perhitungan bunganya tidak berubah.
        DB::table('anggota_koperasi')->orderBy('id')->get(['id', 'tanggal_join'])->each(function ($row) {
            DB::table('anggota_koperasi')->where('id', $row->id)->update([
                'jenis_keanggotaan' => 'anggota',
                'kode_anggota' => sprintf('KPJ-%s-%04d', substr((string) ($row->tanggal_join ?: date('Y')), 0, 4), $row->id),
                'diverifikasi_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('anggota_koperasi', function (Blueprint $table) {
            $table->dropUnique(['kode_anggota']);
            $table->dropColumn(['jenis_keanggotaan', 'kode_anggota', 'diverifikasi_at', 'diverifikasi_oleh']);
        });
    }
};
