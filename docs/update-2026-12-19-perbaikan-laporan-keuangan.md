# Update 19 Des 2026 — Perbaikan Lembar Saldo, Laba Rugi, SMK & Buku Besar

Dokumen ini untuk yang meng-update aplikasi di hosting.

## Masalah yang diperbaiki

| # | Keluhan | Penyebab | Perbaikan |
|---|---------|----------|-----------|
| 1 | Lembar Saldo & Laba Rugi tidak bisa diakses (balik ke Dasbor Keuangan, "Gagal memuat laporan …") | Query daftar batch impor memakai `SELECT finance_statement_batches.*` + `GROUP BY` kolom manual, tapi kolom `audit_status` (migrasi Agustus 2026) tidak ikut di `GROUP BY`. MySQL 8 lokal mentolerir, **MariaDB di hosting menolak (ONLY_FULL_GROUP_BY)**, sehingga halaman gagal. Buku Besar tidak terkena karena tabel batch-nya tidak punya kolom tambahan. | Hitung jumlah baris lewat subquery (tanpa `GROUP BY`) di `FinanceImportedStatementService::getBatchOptions()` dan `FinanceGeneralLedgerService::getBatchOptions()`. Kode impor & Komparasi Audit kini juga aman bila kolom `audit_status` belum ada. Migrasi `audit_status` dibuat idempotent. |
| 2 | Input/data SMK "hilang" (sejak Juni 2026) | (a) Periode default laporan selalu bulan faktur terakhir **semua** kategori (Des 2026 milik SD & TK), jadi saat pilih SMK (faktur terakhir Nov 2026) laporannya kosong. (b) Lembar Saldo hanya menghitung mutasi bulan terpilih, sehingga saldo SMK sejak Juni tidak terbawa. | (a) Periode default kini mengikuti faktur terposting terakhir **kategori yang dipilih**. (b) Lembar Saldo (jurnal sistem) dihitung **kumulatif s.d. akhir periode**. |
| 3 | Buku Besar tidak mendeteksi data padahal faktur sudah diinput | Buku Besar sistem hanya menampilkan akun yang ada transaksi di bulan terpilih, tanpa saldo awal. Faktur DRAFT juga tidak dibaca laporan tanpa pemberitahuan. | Buku Besar sistem kini menampilkan baris **SALDO AWAL** (jurnal sebelum periode; akun pendapatan/beban direset per tahun buku) dan akun yang hanya punya saldo awal. Halaman laporan menampilkan petunjuk bila periode kosong (tautan ke periode jurnal terakhir / semua periode) dan bila ada **faktur DRAFT** yang belum diposting. |

Data di database tidak diubah — data faktur SMK sejak Juni 2026 masih utuh (40 faktur terposting).

## Langkah update di hosting

```bash
git pull origin ADMINKOPERASIFUSION
composer install --no-dev --optimize-autoloader   # jika ada perubahan dependency (update ini tidak menambah dependency)
php artisan migrate --force                        # menjalankan migrasi yang tertunda, termasuk audit_status
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Catatan:
- Di dump hosting (`database/sql/u604685589_mkmyosa_koperasi_integrated.sql`) migrasi
  `2026_08_27_190331_add_audit_status_to_finance_statement_batches_table` dan beberapa migrasi Desember belum jalan.
  `php artisan migrate --force` akan menjalankannya; migrasi `audit_status` aman dijalankan ulang.
- Setelah update, buka **Keuangan → Lembar Saldo / Laba Rugi / Buku Besar**, pilih kategori **SMK** — periode otomatis ke bulan jurnal SMK terakhir.

## File yang diubah

- `app/Services/Finance/FinanceImportedStatementService.php` — batch options tanpa GROUP BY; guard `audit_status`.
- `app/Services/Finance/FinanceGeneralLedgerService.php` — batch options tanpa GROUP BY.
- `app/Services/Finance/FinancialStatementService.php` — lembar saldo kumulatif, saldo awal buku besar, info DRAFT/periode.
- `app/Http/Requests/Finance/FinanceStatementFilterRequest.php` — periode default per kategori.
- `app/Http/Controllers/Finance/FinanceStatementController.php` — guard Komparasi Audit; penggabungan saldo awal sistem + impor.
- `resources/views/finance/partials/statement-filter.blade.php` — petunjuk periode kosong & faktur DRAFT.
- `resources/views/finance/balance-sheet.blade.php` — keterangan saldo kumulatif.
- `database/migrations/2026_08_27_190331_add_audit_status_to_finance_statement_batches_table.php` — idempotent.
- `tests/Feature/FinanceStatementSmkRegressionTest.php` — test regresi.
