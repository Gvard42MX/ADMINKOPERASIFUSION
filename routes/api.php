<?php

use App\Http\Controllers\Koperasi\Api\ApiTokenController;
use App\Http\Controllers\Koperasi\Api\BuktiController;
use App\Http\Controllers\Koperasi\Api\LaporanController;
use App\Http\Controllers\Koperasi\Api\PembayaranCicilanController;
use App\Http\Controllers\Koperasi\Api\PinjamanController;
use App\Http\Controllers\Koperasi\Api\SimpananController;
use App\Http\Controllers\Koperasi\Api\SuratKetentuanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('tokens', [ApiTokenController::class, 'store'])
        ->middleware('throttle:api-token');

    Route::middleware('api.koperasi_token')->group(function () {
        Route::delete('tokens/current', [ApiTokenController::class, 'destroyCurrent']);
        Route::get('simpanan', [SimpananController::class, 'index'])
            ->middleware('api.koperasi_role:admin,pengawas,customer');
        Route::get('simpanan/statistik', [SimpananController::class, 'statistik'])
            ->middleware('api.koperasi_role:admin,pengawas,customer');
        Route::post('simpanan', [SimpananController::class, 'store'])
            ->middleware(['api.koperasi_role:admin', 'no_duplicate']);
        Route::post('simpanan/penarikan', [SimpananController::class, 'tarik'])
            ->middleware(['api.koperasi_role:admin', 'no_duplicate']);

        Route::get('surat-ketentuan-pinjaman/aktif', [SuratKetentuanController::class, 'aktif'])
            ->middleware('api.koperasi_role:admin,customer');
        Route::get('surat-ketentuan-pinjaman/unduh', [SuratKetentuanController::class, 'unduh'])
            ->middleware('api.koperasi_role:admin,customer');
        Route::post('surat-ketentuan-pinjaman/setujui', [SuratKetentuanController::class, 'setujui'])
            ->middleware('api.koperasi_role:admin,customer');

        Route::get('pinjaman', [PinjamanController::class, 'index'])
            ->middleware('api.koperasi_role:admin,pengawas,customer');
        Route::put('pinjaman/{pinjaman}', [PinjamanController::class, 'update'])
            ->middleware('api.koperasi_role:admin');
        Route::post('pinjaman/{pinjaman}/approval', [PinjamanController::class, 'approval'])
            ->middleware('api.koperasi_role:admin')
            ->name('api.koperasi.pinjaman.approval');
        Route::patch('pinjaman/{pinjaman}/batalkan', [PinjamanController::class, 'batalkan'])
            ->middleware('api.koperasi_role:admin');

        Route::get('pinjaman/{pinjaman}/cicilan', [PembayaranCicilanController::class, 'index'])
            ->middleware('api.koperasi_role:admin');
        Route::post('pinjaman/{pinjaman}/cicilan', [PembayaranCicilanController::class, 'store'])
            ->middleware(['api.koperasi_role:admin', 'no_duplicate']);
        Route::put('cicilan/{pembayaran}', [PembayaranCicilanController::class, 'update'])
            ->middleware('api.koperasi_role:admin');

        Route::get('laporan', [LaporanController::class, 'index'])
            ->middleware('api.koperasi_role:admin,pengawas');
        Route::get('laporan/export/{format}', [LaporanController::class, 'export'])
            ->middleware('api.koperasi_role:admin,pengawas');
        Route::get('bukti/{jurnal}', [BuktiController::class, 'show'])
            ->middleware('api.koperasi_role:admin,pengawas');
    });
});
