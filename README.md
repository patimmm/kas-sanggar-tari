# Sistem Manajemen Kas Sanggar Tari (KasKu Sanggar)

Aplikasi web berbasis **Laravel** untuk mengelola keuangan **Sanggar Tari Sekar Budaya**, mencakup pengaturan iuran bulanan anggota, deteksi otomatis tagihan belum bayar dan tunggakan periode sebelumnya, unggah bukti pembayaran serta verifikasi bendahara, pencatatan pemasukan lain (seperti honor pentas, sewa kostum, atau donasi) dan rincian pengeluaran per item beserta bukti nota, hingga pelaporan keuangan bulanan berantai yang dapat diekspor ke **PDF** dan **Excel**.

## Identitas & Konteks Proyek
- **Topik / Judul:** Manajemen Keuangan Pribadi / Kas Organisasi (Studi Kasus: **Kas Sanggar Tari**)
- **Mata Kuliah:** Pemrograman Web II
- **Pengelola / Bendahara:** Fatimatus Sholihah
- **Saluran Pembayaran:** **DANA `085748092636` a.n. Fatimatus Sholihah** & **QRIS** (`public/images/qris-dana.jpeg`)
- **Direktori Pengembangan Lokal:** `C:\laragon\www\PEMROGRAMAN_WEB_II\kas-organisasi`

## Teknologi yang Digunakan
- **Backend Framework:** **PHP 8.x** & **Laravel 10+**
- **Database:** **MySQL / MariaDB** (`db_kas_organisasi`)
- **Frontend & Tampilan:** **Blade Template**, **Bootstrap 5.3**, **Bootstrap Icons**, dan font **Plus Jakarta Sans**
- **Paket Ekspor Dokumen:**
  - `barryvdh/laravel-dompdf` untuk ekspor laporan bulanan ke **PDF**
  - `maatwebsite/excel` untuk ekspor laporan bulanan ke **Excel (`.xlsx`)**

## Struktur Folder Utama Proyek
- `app/Http/Controllers/` — Mengatur autentikasi (`AuthController`), ringkasan dashboard (`DashboardController`), tagihan & verifikasi (`TagihanKasController`), pemasukan & pengeluaran (`TransaksiController`), serta laporan & ekspor (`LaporanController`).
- `app/Http/Middleware/AdminMiddleware.php` — Membatasi akses fitur khusus bendahara/admin (`role = admin`) agar tidak bisa diakses sembarangan oleh anggota.
- `app/Exports/LaporanKasExport.php` — Kelas eksportir laporan keuangan bulanan ke file **Excel**.
- `app/Models/` — Model Eloquent untuk `User`, `KasSetting`, `TagihanKas`, `Pemasukan`, dan `Pengeluaran`.
- `database/migrations/` — Definisi skema tabel database.
- `database/seeders/` — Data awal contoh untuk sanggar tari, bendahara, anggota, tagihan, pemasukan, dan pengeluaran.
- `public/images/qris-dana.jpeg` — Gambar kode **QRIS DANA** untuk pembayaran iuran sanggar.
- `resources/views/` — Tampilan halaman login, layout utama, dashboard admin & anggota, daftar tagihan, halaman terpisah pemasukan dan pengeluaran, serta laporan bulanan.
- `routes/web.php` — Definisi rute aplikasi dan middleware perlindungan akses.

## Fitur Utama & Hak Akses Per Role

### 1. Bendahara / Admin Sanggar (`role = admin`)
- **Dashboard Bendahara:** Menampilkan **saldo kas sanggar** saat ini, jumlah tagihan berstatus **Menunggu verifikasi**, daftar anggota yang belum lunas pada periode berjalan, serta deteksi **tunggakan** dari periode-periode sebelumnya.
- **Pengaturan Nominal & Generate Tagihan:** Mengatur nominal iuran bulanan sanggar dan men-generate tagihan per periode (`YYYY-MM`) untuk seluruh anggota sanggar yang aktif tanpa menduplikasi tagihan yang sudah ada.
- **Verifikasi Pembayaran:** Memeriksa bukti pembayaran yang sudah diunggah anggota dan mengubah status tagihan menjadi **Lunas** beserta pencatatan waktu verifikasi.
- **Pencatatan Pemasukan Lain:** Mengelola halaman khusus pemasukan di luar iuran rutin bulanan (seperti honor pentas seni, sponsorship, atau donasi) lengkap dengan tanggal, sumber, keterangan, dan nominal.
- **Pencatatan Rincian Pengeluaran Per Item:** Mengelola halaman khusus pengeluaran secara rinci per item (tanggal, kategori seperti **Kostum & Properti** atau **Latihan & Konsumsi**, keterangan item, nominal, dan foto/nota opsional).
- **Laporan Keuangan Bulanan & Ekspor:** Menampilkan **saldo awal** otomatis dari akumulasi periode sebelumnya, pemasukan iuran lunas, pemasukan lain-lain, total pemasukan, total pengeluaran, **saldo akhir**, rincian pengeluaran per item, subtotal pengeluaran per kategori, daftar anggota lunas dan menunggak, filter per bulan, serta unduh **PDF** dan **Excel**.

### 2. Anggota Sanggar (`role = anggota`)
- **Dashboard Anggota:** Menampilkan informasi pembayaran sanggar (**DANA `085748092636` a.n. Fatimatus Sholihah** dan **QRIS**), rincian tagihan iuran periode berjalan beserta statusnya, serta daftar tunggakan periode sebelumnya agar mudah dilunasi.
- **Pembayaran & Unggah Bukti:** Memilih metode pembayaran (**Transfer Bank**, **QRIS**, atau **Virtual Account**), melakukan pembayaran ke DANA atau QRIS, lalu mengunggah file bukti bayar (**JPG**, **JPEG**, atau **PNG**) sehingga status tagihan berubah menjadi **Menunggu verifikasi**.
- **Laporan Bulanan:** Memantau transparansi rekap keuangan sanggar per periode (tanpa menampilkan daftar status iuran anggota lain).

## Alur Kerja Utama Sistem
1. Admin/bendahara menetapkan nominal iuran bulanan dan men-generate tagihan untuk periode tertentu bagi anggota aktif.
2. Anggota melihat tagihan bulan berjalan maupun tunggakan bulan lalu, lalu melakukan pembayaran via **DANA** atau **QRIS** dan mengunggah bukti pembayaran.
3. Status tagihan berpindah dari **Belum bayar** menjadi **Menunggu verifikasi**.
4. Bendahara meninjau bukti bayar lalu menekan tombol **Verifikasi Lunas** sehingga status berubah menjadi **Lunas** dan ikut diperhitungkan sebagai pemasukan kas.
5. Bendahara mencatat pemasukan tambahan dan pengeluaran per item beserta kategorinya pada menu transaksi.
6. Halaman laporan menghitung **saldo awal** secara berantai dari transaksi dan tagihan lunas sebelum periode yang dipilih, lalu menjumlahkan pemasukan dan mengurangkan pengeluaran untuk menghasilkan **saldo akhir**.

## Struktur Database (`db_kas_organisasi`)
- `users` — Menyimpan data pengguna dan peran (`id`, `name`, `nim` sebagai ID anggota sanggar, `email`, `password`, `role`, `is_active`, timestamps).
- `kas_settings` — Menyimpan identitas sanggar, nominal iuran bulanan default, dan informasi pembayaran (`id`, `nama_organisasi`, `nominal_bulanan`, `info_rekening`, timestamps).
- `tagihan_kas` — Menyimpan tagihan iuran bulanan per anggota (`id`, `user_id`, `periode`, `nominal`, `status`, `metode_pembayaran`, `bukti_bayar`, `tanggal_bayar`, `verified_at`, timestamps).
- `pemasukans` — Menyimpan catatan pemasukan lain sanggar (`id`, `tanggal`, `sumber`, `keterangan`, `nominal`, timestamps).
- `pengeluarans` — Menyimpan catatan pengeluaran per item (`id`, `tanggal`, `kategori`, `keterangan`, `nominal`, `bukti_nota`, timestamps).

## Langkah Instalasi
1. Ekstrak atau clone proyek ke direktori web server lokal, misalnya:
   `C:\laragon\www\PEMROGRAMAN_WEB_II\kas-organisasi`
2. Pastikan gambar QRIS DANA sudah ditempatkan pada:
   `public/images/qris-dana.jpeg`
3. Buka terminal atau **CMD** di dalam folder proyek, lalu pasang dependensi dan siapkan file konfigurasi `.env`:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database `db_kas_organisasi` di MySQL/MariaDB, lalu sesuaikan pengaturan `DB_*` pada file `.env`.
5. Siapkan database dengan mengimpor file `.sql` yang disertakan atau menjalankan migrasi beserta seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Pastikan folder penyimpanan publik `public/storage` sudah tersedia (atau jalankan `php artisan storage:link` jika diperlukan agar file bukti pembayaran dan nota dapat diakses).
7. Jalankan server aplikasi:
   ```bash
   php artisan serve
   ```

## Akun Login Contoh
Sesuaikan kredensial berikut dengan data yang ada di database atau seeder proyek kamu:
- **Admin / Bendahara:** `admin@kas.test` | Password: `password123`
- **Anggota:** `aulia@kas.test` | Password: `password123`