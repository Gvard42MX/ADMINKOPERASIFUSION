<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Koperasi: denda otomatis
|--------------------------------------------------------------------------
| Diport dari sistem koperasi asli. Memperbarui denda keterlambatan dan status
| Menunggak untuk semua pinjaman Aktif/Menunggak. Dijadwalkan harian 00:05
| (lihat App\Console\Kernel), atau manual: php artisan koperasi:hitung-denda
*/
Artisan::command('koperasi:hitung-denda', function () {
    $count = \App\Services\Koperasi\PinjamanDendaService::sinkronSemua();

    $this->info("Denda disinkronkan untuk {$count} pinjaman.");
})->purpose('Hitung denda keterlambatan dan status Menunggak pinjaman koperasi secara otomatis');
