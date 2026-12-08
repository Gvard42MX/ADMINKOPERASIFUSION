# Laporan Audit Integrasi Koperasi ke SOY YPIK

Tanggal: 8 Desember 2026
Pembanding: aplikasi koperasi asli di `C:\laragon\www\koperasi-main\koperasi-main`

## Ringkasan

Modul koperasi sudah **terintegrasi penuh** ke sistem SOY YPIK. Hasilnya:

- **Fitur:** seluruh fitur aplikasi asli ada, dengan satu pengecualian yang punya padanan setara (lupa password, lihat bagian 2).
- **Dashboard superadmin:** kini menampilkan unit bisnis Koperasi dengan data langsung dari database.
- **Bug dan celah keamanan:** 15 ditemukan dan sudah diperbaiki. Hampir semuanya **sudah ada sejak aplikasi koperasi asli**, bukan akibat proses integrasi.
- **Test otomatis:** seluruhnya lulus, yaitu 113 lulus, 2 dilewati karena plugin Wablas (modul blast) tidak terpasang, 0 gagal, dan 0 peringatan.

## 1. Kelengkapan fitur (dibandingkan dengan aplikasi asli)

| Area | Status |
|---|---|
| Model (14), service, export (5), import (3), mail (3) | Lengkap, 1:1 dengan aslinya |
| Semua route web dan API `api/v1/*` | Lengkap (dicocokkan otomatis per route) |
| Logika bisnis controller (simpanan, penarikan, pinjaman, cicilan, ledger) | Sama dengan aslinya. Selisih kode hanya perapian dan penggantian nama role `customer` → `Anggota Koperasi` |
| Registrasi dan OTP email | Ada, dipindah ke `Auth/RegisterController` milik sistem induk |
| Lupa password berbasis OTP | **Diganti** dengan link reset via email yang dipakai bersama semua unit. Sudah dites untuk akun anggota |
| Penjadwal denda harian `koperasi:hitung-denda` | **Tidak ikut terbawa saat integrasi.** Sekarang sudah ditambahkan (lihat bagian 3) |

## 2. Hak akses per role

| Role | Akses koperasi |
|---|---|
| Sistem Management, IT Support (superadmin) | Semua fitur koperasi + ringkasan di dashboard |
| Admin Koperasi | Semua fitur admin koperasi |
| Pembina | Baca saja: dashboard, anggota, simpanan, pinjaman, kas, laporan, pengawas, log |
| Admin Pelunasan | Pelunasan saja |
| Pengawas Koperasi | Dashboard dan laporan pengawas |
| Anggota Koperasi | Portal anggota saja (data miliknya sendiri) |
| Finance, Blasting, Asset Manager, QC, Admin, User | Tidak punya akses koperasi |

Keamanan API: token disimpan dalam bentuk hash SHA-256, berlaku 30 hari, permintaan token dibatasi (throttle), dan tiap endpoint dibatasi per role.

## 3. Integrasi superadmin dan dashboard

- **`/dashboard` (unit bisnis):** ada bagian baru **"Unit Bisnis Koperasi"** yang berisi:
  - jumlah anggota,
  - total simpanan (pokok/wajib/sukarela),
  - piutang pinjaman berjalan dan total yang sudah terbayar,
  - pinjaman menunggak dan dendanya,
  - saldo kas usaha,
  - antrean persetujuan (pengajuan pinjaman dan verifikasi).

  Ada juga grafik **arus dana 6 bulan**. Semua angka dibaca langsung dari database dan ikut diperbarui oleh auto-refresh dashboard. Bagian ini tampil untuk Sistem Management, IT Support, Pembina, dan Admin Koperasi, dan tidak tampil untuk role yang tidak punya izin koperasi.
- **Dashboard Sistem Management:** ada panel baru **"Unit Bisnis: Koperasi"** yang berisi angka yang sama, dengan tautan ke tiap halaman koperasi.
- **Dashboard koperasi** dan dashboard superadmin kini memakai satu sumber perhitungan yang sama (`KoperasiSummaryService`), sehingga angkanya selalu konsisten.

## 4. Bug dan celah yang ditemukan dan diperbaiki

| # | Masalah | Dampak | Asal |
|---|---|---|---|
| 1 | **XSS tersimpan**: keterangan, nama, dan ID anggota disisipkan ke tabel lewat `innerHTML` tanpa escape (laporan, kas usaha, pinjaman, simpanan) | Anggota bisa menyisipkan skrip lewat kolom keterangan setoran atau pengajuan, lalu skrip itu berjalan di browser admin | Aplikasi asli |
| 2 | Penjadwal denda harian tidak ikut diintegrasikan | Status Menunggak dan denda hanya diperbarui saat admin membuka detail satu pinjaman, sehingga dashboard, laporan, dan halaman anggota menampilkan angka basi | Integrasi |
| 3 | Pinjaman berstatus Pengajuan/Ditolak bisa dilunasi atau dibayar | Pinjaman yang belum disetujui bisa tercatat lunas | Aplikasi asli |
| 4 | Edit transaksi **penarikan** menambah saldo, bukan mengurangi | Saldo simpanan anggota salah | Aplikasi asli |
| 5 | Hapus anggota yang masih punya pinjaman atau saldo | Pinjaman dan transaksinya ikut terhapus permanen (cascade) | Aplikasi asli |
| 6 | Setoran admin, ACC, cicilan, dan pelunasan lewat web tidak dicatat ke jurnal dan riwayat pembayaran | Laporan versi API tidak lengkap, dan riwayat pembayaran kosong | Aplikasi asli |
| 7 | "Total terbayar" di dashboard = plafond − sisa | Hasilnya bisa negatif, karena sisa sudah termasuk bunga | Aplikasi asli |
| 8 | Grafik arus dana menghitung penarikan sebagai uang masuk, dan pinjaman yang ditolak sebagai uang keluar | Grafik tidak akurat | Aplikasi asli |
| 9 | Jatuh tempo dihitung dari tanggal **pengajuan** | Jika ACC lama, anggota langsung terkena denda | Aplikasi asli |
| 10 | Bayar cicilan: status Menunggak tidak kembali ke Aktif, dan denda tidak ikut dilunasi | Status salah, denda baru tertagih di cicilan terakhir | Aplikasi asli |
| 11 | ACC ganda (klik dua kali atau dua admin) tidak dikunci | Pencairan bisa tercatat dua kali | Aplikasi asli |
| 12 | **Setoran anggota langsung menambah saldo** tanpa bukti transfer | Anggota bisa menambah saldo simpanannya sendiri tanpa uang masuk | Aplikasi asli |
| 13 | Laporan keuangan: penarikan dihitung sebagai pemasukan, pinjaman yang belum dicairkan/ditolak dihitung sebagai pengeluaran, dan angsuran dikarang dari nominal/tenor, bukan dari pembayaran riil | Total pemasukan, pengeluaran, dan saldo di laporan dan export salah | Aplikasi asli |
| 14 | Total dan grafik di halaman Simpanan admin menjumlahkan penarikan sebagai setoran | Total simpanan terlalu besar | Aplikasi asli |
| 15 | Export CSV laporan versi API tidak dilindungi dari *formula injection* | Teks keterangan seperti `=HYPERLINK(...)` bisa dijalankan saat file dibuka di Excel | Aplikasi asli |

Perbaikan dari putaran sebelumnya: OTP kirim ulang selalu ditolak (bug Carbon 3), template Blade `@php(...)` yang membuat banyak halaman error 500, dan halaman audit-comparison.

### Perubahan alur setoran simpanan anggota

- Anggota **wajib mengunggah bukti transfer** (JPG/PNG/WEBP/PDF, maks. 5 MB). Tanggal setoran tidak boleh di masa depan.
- Setoran tercatat sebagai **"Menunggu Verifikasi"** dan **belum** menambah saldo. Anggota tetap bisa melihatnya di halaman Simpanan dan Riwayat.
- Admin memprosesnya di menu **Verifikasi** (filter jenis "Setoran"), lengkap dengan jenis simpanan, nominal, dan bukti yang bisa diunduh.
- **Disetujui:** saldo bertambah dan jurnal tercatat, dalam satu transaksi database yang dikunci. Persetujuan ganda tidak menambah saldo dua kali.
- **Ditolak:** status menjadi "Ditolak", saldo tidak berubah, dan pengajuan tidak bisa disetujui lagi.
- Setoran yang menunggu atau ditolak tidak ikut dihitung di dashboard, laporan, export, maupun grafik.
- Setoran yang dicatat langsung oleh admin tetap langsung berlaku seperti sebelumnya.
- Migrasi baru: `2026_12_08_000001_link_pengajuan_verifikasi_to_transactions`, sudah dijalankan di `soy_ypik`.

## 5. Hasil pengujian

- **Test baru `KoperasiIntegrasiSuperadminTest` (13 test):**
  - dashboard superadmin memuat data dari database,
  - panel Sistem Management,
  - pembatasan per role,
  - pencatatan jurnal dan riwayat pembayaran,
  - edit penarikan,
  - perintah denda harian,
  - jatuh tempo dari tanggal pencairan,
  - sinkronisasi denda tanpa cron,
  - escape XSS,
  - reset password anggota,
  - perlindungan hapus anggota,
  - setoran anggota yang ditolak tidak mengubah saldo,
  - total laporan memakai arah transaksi dan hanya pinjaman yang sudah dicairkan.
- **`KoperasiWorkflowTest`:** alur lengkap dari setoran anggota (menunggu → disetujui), pengajuan, ACC, verifikasi bukti, cicilan, hingga pelunasan.
- **`KoperasiSmokeTest` dan `AllPagesSmokeTest`:** semua halaman dibuka per role tanpa error 5xx.
- **Seluruh suite:** 113 lulus, 0 gagal, 0 *risky*. Konfigurasi `phpunit.xml` sudah dimigrasi ke skema PHPUnit 12. Semua template Blade lolos kompilasi (`php artisan view:cache`).

## 6. Hal yang perlu keputusan atau tindakan Anda

1. **Laporan keuangan kini dihitung dari transaksi riil:** setoran, penarikan, pencairan, angsuran, dan kas usaha. Jika admin pernah mengoreksi saldo anggota langsung lewat menu Edit Anggota (tanpa transaksi), koreksi itu tidak muncul di laporan.
2. **Denda keterlambatan masih 0%** di Pengaturan Bunga, sehingga fitur denda belum aktif. Isi persentasenya di menu Koperasi → Pengaturan Bunga.
3. **Penjadwal (cron):** agar denda diperbarui setiap pukul 00:05, jalankan `php artisan schedule:run` setiap menit lewat Windows Task Scheduler di server. Tanpa penjadwal pun, denda tetap disinkronkan otomatis satu kali per hari saat halaman koperasi pertama kali dibuka.
4. **Pembagian kas 90% bank / 10% tunai** di dashboard koperasi adalah asumsi tetap bawaan aplikasi asli, bukan data riil.
5. **Data:** database `soy_ypik` saat ini berisi 2 anggota tanpa transaksi. Database koperasi asli (`kopsyariah_ypik_db`) hanya berisi 10 transaksi kas contoh tahun 2023, jadi tidak ada data riil yang perlu dimigrasi.

## File yang diubah atau ditambahkan

- **Baru:**
  - `database/migrations/2026_12_08_000001_link_pengajuan_verifikasi_to_transactions.php`
  - `app/Services/Koperasi/KoperasiSummaryService.php`
  - `app/Services/Koperasi/PinjamanDendaService.php`
  - `tests/Feature/KoperasiIntegrasiSuperadminTest.php`
- **Diubah:**
  - `DashboardController`, `SystemManagementController`
  - `Koperasi/{KoperasiDashboard, Pinjaman, Pelunasan, Simpanan, Anggota, MemberPortal, Pengawas, Verifikasi, Laporan}Controller`, `Koperasi/Api/{Simpanan, Laporan}Controller`
  - `LedgerService`, `SimpananExport`, model `Pinjaman`, `TransaksiSimpanan`, `PengajuanVerifikasi`
  - `routes/console.php`, `app/Console/Kernel.php`
  - view: `dashboard/index`, `system-management/index`, `koperasi/layouts/app`, `koperasi/{laporan, kas-usaha, pinjaman, simpanan}`, `koperasi/verifikasi/index`, `koperasi/customer/simpanan`
  - test: `KoperasiWorkflowTest`, `RoleAccessTest`, `Config/MenuConfigurationTest`; `phpunit.xml` (migrasi skema)
