<?php

use App\Http\Controllers\Koperasi\ActivityLogController;
use App\Http\Controllers\Koperasi\AnggotaController;
use App\Http\Controllers\Koperasi\Api\LaporanController as ApiLaporanController;
use App\Http\Controllers\Koperasi\Api\SimpananController as ApiSimpananController;
use App\Http\Controllers\Koperasi\KasUsahaController;
use App\Http\Controllers\Koperasi\KoperasiDashboardController;
use App\Http\Controllers\Koperasi\LaporanController;
use App\Http\Controllers\Koperasi\MemberPortalController;
use App\Http\Controllers\Koperasi\PelunasanController;
use App\Http\Controllers\Koperasi\PengaturanBungaController;
use App\Http\Controllers\Koperasi\PembinaSimpananController;
use App\Http\Controllers\Koperasi\PengawasController;
use App\Http\Controllers\Koperasi\PinjamanController;
use App\Http\Controllers\Koperasi\ProfileController;
use App\Http\Controllers\Koperasi\SimpananController;
use App\Http\Controllers\Koperasi\SuratKetentuanController;
use App\Http\Controllers\Koperasi\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('koperasi')
    ->name('koperasi.')
    ->middleware('auth')
    ->group(function () {

        // Dashboard Admin Koperasi
        Route::get('/dashboard', [KoperasiDashboardController::class, 'index'])
            ->middleware('check_access:koperasi_dashboard.read')
            ->name('dashboard');

        // Simpanan Saya: akun internal (Pembina) mengajukan setoran tanpa membuat akun anggota baru.
        Route::prefix('simpanan-saya')
            ->name('simpanan-saya.')
            ->group(function () {
                Route::get('/', [PembinaSimpananController::class, 'index'])
                    ->middleware('check_access:koperasi_simpanan_saya.read')
                    ->name('index');
                Route::post('/', [ApiSimpananController::class, 'customerStore'])
                    ->middleware(['check_access:koperasi_simpanan_saya.write', 'no_duplicate'])
                    ->name('store');
            });

        // Anggota
        Route::prefix('anggota')
            ->name('anggota.')
            ->controller(AnggotaController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_anggota.read')->name('index');
                Route::get('/export', 'export')->middleware('check_access:koperasi_anggota.read')->name('export');
                Route::get('/template', 'template')->middleware('check_access:koperasi_anggota.read')->name('template');
                Route::get('/print', 'print')->middleware('check_access:koperasi_anggota.read')->name('print');
                Route::get('/download-pdf', 'downloadPdf')->middleware('check_access:koperasi_anggota.read')->name('downloadPdf');
                Route::post('/import', 'import')->middleware('check_access:koperasi_anggota.write')->name('import');
                Route::post('/', 'store')->middleware('check_access:koperasi_anggota.write')->name('store');
                Route::post('/{anggota}/verifikasi', 'verifikasi')->middleware('check_access:koperasi_anggota.write')->name('verifikasi');
                Route::delete('/{anggota}/verifikasi', 'batalkanVerifikasi')->middleware('check_access:koperasi_anggota.write')->name('batalkan-verifikasi');
                Route::get('/{anggota}', 'show')->middleware('check_access:koperasi_anggota.read')->name('show');
                Route::put('/{anggota}', 'update')->middleware('check_access:koperasi_anggota.write')->name('update');
                Route::delete('/{anggota}', 'destroy')->middleware('check_access:koperasi_anggota.write')->name('destroy');
            });

        // Simpanan
        Route::prefix('simpanan')
            ->name('simpanan.')
            ->controller(SimpananController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_simpanan.read')->name('index');
                Route::get('/export', 'export')->middleware('check_access:koperasi_simpanan.read')->name('export');
                Route::get('/template', 'template')->middleware('check_access:koperasi_simpanan.read')->name('template');
                Route::get('/print', 'print')->middleware('check_access:koperasi_simpanan.read')->name('print');
                Route::get('/download-pdf', 'downloadPdf')->middleware('check_access:koperasi_simpanan.read')->name('downloadPdf');
                Route::post('/import', 'import')->middleware('check_access:koperasi_simpanan.write')->name('import');
                Route::post('/', 'store')->middleware(['check_access:koperasi_simpanan.write', 'no_duplicate'])->name('store');
                Route::get('/{transaction}', 'show')->middleware('check_access:koperasi_simpanan.read')->name('show');
                Route::put('/{transaction}', 'update')->middleware('check_access:koperasi_simpanan.write')->name('update');
            });

        // Pinjaman
        Route::prefix('pinjaman')
            ->name('pinjaman.')
            ->controller(PinjamanController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_pinjaman.read')->name('index');
                Route::get('/template', 'template')->middleware('check_access:koperasi_pinjaman.read')->name('template');
                Route::get('/export', 'export')->middleware('check_access:koperasi_pinjaman.read')->name('export');
                Route::post('/import', 'import')->middleware('check_access:koperasi_pinjaman.write')->name('import');
                Route::post('/', 'store')->middleware('check_access:koperasi_pinjaman.write')->name('store');
                Route::post('/{pinjaman}/acc', 'acc')->middleware('check_access:koperasi_pinjaman.write')->name('acc');
                Route::post('/{pinjaman}/tolak', 'tolak')->middleware('check_access:koperasi_pinjaman.write')->name('tolak');
                Route::post('/{pinjaman}/bayar', 'bayar')->middleware(['check_access:koperasi_pinjaman.write', 'no_duplicate'])->name('bayar');
                Route::post('/{pinjaman}/kirim-notifikasi', 'kirimNotifikasi')->middleware('check_access:koperasi_pinjaman.write')->name('kirimNotifikasi');
                Route::get('/{pinjaman}/bukti-transfer', 'buktiTransfer')->name('bukti-transfer');
                Route::get('/{pinjaman}/bukti-potongan', 'buktiPotongan')->name('bukti-potongan');
                Route::get('/{pinjaman}', 'show')->middleware('check_access:koperasi_pinjaman.read')->name('show');
            });

        // Pelunasan
        Route::prefix('pelunasan')
            ->name('pelunasan.')
            ->controller(PelunasanController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_pelunasan.read')->name('index');
                Route::get('/{pinjaman}', 'show')->middleware('check_access:koperasi_pelunasan.read')->name('show');
                Route::post('/{pinjaman}', 'store')->middleware(['check_access:koperasi_pelunasan.write', 'no_duplicate'])->name('store');
            });

        // Kas Usaha
        Route::prefix('kas-usaha')
            ->name('kas-usaha.')
            ->controller(KasUsahaController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_kas_usaha.read')->name('index');
                Route::post('/', 'store')->middleware('check_access:koperasi_kas_usaha.write')->name('store');
                Route::get('/{transaction}', 'show')->middleware('check_access:koperasi_kas_usaha.read')->name('show');
                Route::put('/{transaction}', 'update')->middleware('check_access:koperasi_kas_usaha.write')->name('update');
                Route::delete('/{transaction}', 'destroy')->middleware('check_access:koperasi_kas_usaha.write')->name('destroy');
            });

        // Laporan
        Route::prefix('laporan')
            ->name('laporan.')
            ->group(function () {
                Route::get('/', [LaporanController::class, 'index'])->middleware('check_access:koperasi_laporan.read')->name('index');
                Route::get('/export/{format}', [LaporanController::class, 'export'])->middleware('check_access:koperasi_laporan.read')->name('export');
                Route::get('/template', [LaporanController::class, 'template'])->middleware('check_access:koperasi_laporan.read')->name('template');
                Route::post('/import', [LaporanController::class, 'import'])->middleware('check_access:koperasi_kas_usaha.write')->name('import');
                Route::post('/kirim-email', [ApiLaporanController::class, 'kirimEmail'])
                    ->middleware(['check_access:koperasi_laporan.read', 'throttle:email-relay'])
                    ->name('kirim-email');
            });

        // Pengaturan Bunga
        Route::prefix('pengaturan-bunga')
            ->name('pengaturan-bunga.')
            ->controller(PengaturanBungaController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_pengaturan.read')->name('index');
                Route::put('/{pengaturan}', 'update')->middleware('check_access:koperasi_pengaturan.write')->name('update');
            });

        // Surat Ketentuan (Admin)
        Route::prefix('surat-ketentuan')
            ->name('surat-ketentuan.')
            ->controller(SuratKetentuanController::class)
            ->group(function () {
                Route::get('/', 'adminIndex')->middleware('check_access:koperasi_surat_ketentuan.read')->name('index');
                Route::post('/', 'store')->middleware('check_access:koperasi_surat_ketentuan.write')->name('store');
                Route::post('/{surat}/aktifkan', 'aktifkan')->middleware('check_access:koperasi_surat_ketentuan.write')->name('aktifkan');
                Route::post('/{surat}/nonaktifkan', 'nonaktifkan')->middleware('check_access:koperasi_surat_ketentuan.write')->name('nonaktifkan');
                Route::get('/{surat}/unduh', 'unduhAdmin')->middleware('check_access:koperasi_surat_ketentuan.read')->name('unduh');
            });

        // Verifikasi Anggota
        Route::prefix('verifikasi')
            ->name('verifikasi.')
            ->controller(VerifikasiController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_verifikasi.read')->name('index');
                Route::post('/{verifikasi}/setujui', 'setujui')->middleware('check_access:koperasi_verifikasi.write')->name('setujui');
                Route::post('/{verifikasi}/tolak', 'tolak')->middleware('check_access:koperasi_verifikasi.write')->name('tolak');
                Route::get('/{verifikasi}/unduh', 'unduh')->name('unduh');
            });

        // Activity Logs
        Route::prefix('history')
            ->name('activity-logs.')
            ->controller(ActivityLogController::class)
            ->group(function () {
                Route::get('/', 'index')->middleware('check_access:koperasi_activity_log.read')->name('index');
                Route::get('/export', 'export')->middleware('check_access:koperasi_activity_log.read')->name('export');
            });

        // Profile
        Route::prefix('profile')
            ->name('profile.')
            ->controller(ProfileController::class)
            ->group(function () {
                Route::get('/', 'show')->name('show');
                Route::put('/', 'update')->name('update');
                Route::post('/avatar', 'updateAvatar')->name('avatar');
            });

        // Pengawas
        Route::prefix('pengawas')
            ->name('pengawas.')
            ->middleware('check_access:koperasi_pengawas.read')
            ->controller(PengawasController::class)
            ->group(function () {
                Route::get('/', 'dashboard')->name('dashboard');
                Route::get('/laporan', 'laporan')->name('laporan');
                Route::get('/laporan/simpanan', 'laporanSimpanan')->name('laporan.simpanan');
                Route::get('/laporan/pinjaman', 'laporanPinjaman')->name('laporan.pinjaman');
                Route::get('/laporan/kas-usaha', 'laporanKasUsaha')->name('laporan.kas-usaha');
            });

        // Portal Anggota Koperasi (Customer)
        Route::prefix('member')
            ->name('member.')
            ->middleware('check_access:koperasi_member.read')
            ->group(function () {
                Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('dashboard');
                Route::get('/simpanan', [MemberPortalController::class, 'simpanan'])->name('simpanan');
                Route::post('/simpanan', [ApiSimpananController::class, 'customerStore'])
                    ->middleware(['check_access:koperasi_member.write', 'no_duplicate'])
                    ->name('simpanan.store');
                Route::get('/pinjaman', [MemberPortalController::class, 'pinjaman'])->name('pinjaman');
                Route::post('/pinjaman', [MemberPortalController::class, 'storePinjaman'])
                    ->middleware(['check_access:koperasi_member.write', 'no_duplicate'])
                    ->name('pinjaman.store');
                Route::post('/pinjaman/{pinjaman}/bayar', [MemberPortalController::class, 'bayarPinjaman'])
                    ->middleware(['check_access:koperasi_member.write', 'no_duplicate'])
                    ->name('pinjaman.bayar');
                Route::get('/riwayat', [MemberPortalController::class, 'riwayat'])->name('riwayat');
                Route::get('/profil', [MemberPortalController::class, 'profil'])->name('profil');
                Route::post('/profil/verifikasi', [ProfileController::class, 'storeVerifikasi'])
                    ->middleware('check_access:koperasi_member.write')
                    ->name('profil.verifikasi');
                Route::get('/surat-ketentuan', [SuratKetentuanController::class, 'memberIndex'])->name('surat-ketentuan');
                Route::post('/surat-ketentuan/setujui', [SuratKetentuanController::class, 'setujui'])
                    ->middleware('check_access:koperasi_member.write')
                    ->name('surat-ketentuan.setujui');
                Route::get('/surat-ketentuan/unduh', [SuratKetentuanController::class, 'unduhMember'])->name('surat-ketentuan.unduh');
            });
    });
