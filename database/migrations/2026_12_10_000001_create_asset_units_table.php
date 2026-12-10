<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        foreach (['TK', 'SD', 'Yayasan'] as $name) {
            DB::table('asset_units')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        // Kolom enum diganti teks agar unit baru bisa disimpan.
        Schema::table('assets', function (Blueprint $table) {
            $table->string('unit', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Kolom assets.unit dibiarkan teks supaya data unit tambahan tidak hilang.
        Schema::dropIfExists('asset_units');
    }
};
