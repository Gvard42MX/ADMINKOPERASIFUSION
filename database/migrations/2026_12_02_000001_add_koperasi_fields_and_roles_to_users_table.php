<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nama_lengkap')) {
                $table->string('nama_lengkap')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'nik')) {
                $table->string('nik', 16)->nullable()->unique()->after('nama_lengkap');
            }
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp', 30)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('users', 'no_rekening')) {
                $table->string('no_rekening', 50)->nullable()->after('no_hp');
            }
            if (!Schema::hasColumn('users', 'nama_bank')) {
                $table->string('nama_bank', 100)->nullable()->after('no_rekening');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('nama_bank');
            }
        });

        DB::table('users')
            ->whereNull('nama_lengkap')
            ->update(['nama_lengkap' => DB::raw('name')]);

        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => DB::raw('COALESCE(created_at, NOW())')]);

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY COLUMN role ENUM(
                    'User',
                    'Admin',
                    'IT Support',
                    'Asset Manager',
                    'Finance',
                    'Pembina',
                    'Blasting',
                    'QC',
                    'Sistem Management',
                    'Admin Koperasi',
                    'Admin Pelunasan',
                    'Pengawas Koperasi',
                    'Anggota Koperasi'
                ) NOT NULL DEFAULT 'User'
            ");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::table('users')
                ->whereIn('role', ['Admin Koperasi', 'Admin Pelunasan', 'Pengawas Koperasi', 'Anggota Koperasi'])
                ->update(['role' => 'User']);

            DB::statement("
                ALTER TABLE users
                MODIFY COLUMN role ENUM(
                    'User',
                    'Admin',
                    'IT Support',
                    'Asset Manager',
                    'Finance',
                    'Pembina',
                    'Blasting',
                    'QC',
                    'Sistem Management'
                ) NOT NULL DEFAULT 'User'
            ");
        }

        Schema::table('users', function (Blueprint $table) {
            foreach (['avatar', 'nama_bank', 'no_rekening', 'no_hp', 'alamat', 'email_verified_at', 'nik', 'nama_lengkap'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
