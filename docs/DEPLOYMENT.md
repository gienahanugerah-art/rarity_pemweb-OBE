# Dokumentasi Deployment — Go Find Your MUA

## 1. Informasi Umum Publikasi
* **Nama Aplikasi:** Go Find Your MUA (`pemweb-obe`)
* **URL Aplikasi Produksi:** https://gofindyourmua.infinityfreeapp.com
* **Tanggal Publikasi:** 15 Desember 2026
* **Layanan Hosting:** InfinityFree (Free Hosting Plan)
* **Server & Database MySQL:** `sql304.infinityfree.com` — Database `if0_43702913_pemweb_obe`
* **Versi PHP Lokal (Laragon):** PHP 8.x (Laragon 5 Windows)
* **Versi PHP Online (InfinityFree):** PHP 8.x (Linux Shared Hosting InfinityFree)

## 2. Langkah-Langkah Publikasi (Deployment)
1. **Penyiapan Rencana Uji & Konfigurasi Dinamis:** Menyusun `TEST_PLAN.md` dan memperbarui `config/database.php` agar membaca kredensial database dari berkas `.env` dengan *fallback* lokal.
2. **Backup Database Lokal & Pengamanan Git:** Mengekspor database lokal ke `database/backup_pemweb_obe.sql`, menambahkan pola `database/backup_*.sql` ke `.gitignore`, dan mengunggah salinan cadangan ke Google Drive.
3. **Pembuatan Akun Hosting & Impor Database:** Mendaftarkan subdomain `gofindyourmua.infinityfreeapp.com` pada InfinityFree, membuat database MySQL `if0_43702913_pemweb_obe`, serta mengimpor struktur dan data tabel melalui phpMyAdmin.
4. **Pembaruan Password Akun Demo Produksi:** Menghasilkan *hash* baru menggunakan `password_hash(..., PASSWORD_DEFAULT)` dan memperbarui kolom `password_hash` pada tabel `users` untuk akun `admin@mua.local`.
5. **Unggah Berkas Aplikasi ke Server:** Mengunggah direktori dan berkas aplikasi (`api/`, `assets/`, `config/`, `src/`, `index.html`, `admin.php`) ke `/htdocs` melalui File Manager tanpa menyertakan `.git`, `.env` lokal, maupun `database/`.
6. **Konfigurasi Environment Produksi:** Membuat berkas `.env` di `/htdocs` dengan `APP_ENV=production`, `APP_DEBUG=false`, serta kredensial host, nama database, user, dan password MySQL InfinityFree.
7. **Verifikasi Fungsionalitas Online:** Menguji akses beranda, autentikasi login admin (kredensial valid dan tidak valid), serta penyimpanan bukti tangkapan layar ke dokumentasi.

## 3. Evaluasi 6 Area Kesiapan Publikasi (OBE 14)

| No | Area Evaluasi | Status & Implementasi | Bukti / Artefak |
| :--- | :--- | :--- | :--- |
| 1 | Fungsionalitas Utama | Halaman beranda (`index.html`), navigasi menu MUA/Booking, dan panel autentikasi (`admin.php`) berjalan di server produksi | Screenshot Beranda & Dashboard Admin online |
| 2 | Migrasi Basis Data | Seluruh 9 tabel (`akun`, `alat`, `bookings`, `fasilitas`, `kamar`, `kamar_fasilitas`, `pengajuan_sewa`, `penyewa`, `users`) berhasil diimpor ke `if0_43702913_pemweb_obe` | Screenshot struktur tabel phpMyAdmin InfinityFree |
| 3 | Konfigurasi Lingkungan | Pemisahan konfigurasi lokal dan produksi menggunakan berkas `.env` yang diparsing oleh `config/database.php` | Berkas `config/database.php` & `.env` di `/htdocs` |
| 4 | Keamanan & Kredensial | `.env` dan `database/backup_*.sql` masuk `.gitignore`; `APP_DEBUG=false` aktif; password demo di-hash ulang untuk produksi | `.gitignore`, kueri `UPDATE` hash di phpMyAdmin |
| 5 | Pengujian (Testing) | Perbandingan hasil pengujian lokal (Laragon) dan online (InfinityFree) didokumentasikan pada 18 skenario uji | `TEST_PLAN.md` |
| 6 | Dokumentasi & Kontrol Versi | Laporan deployment, tabel sebelum–sesudah, dan petunjuk `README.md` tersedia serta di-merge dari `testing-publikasi` ke `main` | `docs/DEPLOYMENT.md`, `README.md`, riwayat commit Git |

## 4. Catatan Konfigurasi Penting
* **Pemisahan Kredensial:** Kredensial database produksi (`DB_PASS`) dan password akun demo produksi tidak disimpan di dalam repositori GitHub demi keamanan.
* **Penyembunyian Detail Error:** Pengaturan `APP_DEBUG=false` diterapkan pada `.env` produksi agar informasi internal server tidak terekspos ke pengguna publik.
* **Sensitivitas Nama Berkas (Case-Sensitive):** Server InfinityFree berjalan di atas sistem operasi Linux sehingga penamaan berkas dan path relatif (tanpa awalan `/pemweb-obe/`) harus sesuai persis.

## 5. Tabel Sebelum — Sesudah Deployment

| Indikator | Kondisi Awal | Tindakan | Kondisi Akhir | Bukti |
| :--- | :--- | :--- | :--- | :--- |
| Akses Halaman Login Admin (`admin.php`) | Klik tombol `login admin` menghasilkan `404 Not Found` karena berkas `admin.php` belum terunggah ke `/htdocs` | Mengunggah berkas `admin.php` ke direktori root `/htdocs` pada File Manager InfinityFree | Halaman `admin.php` tampil normal (`200 OK`) dan formulir login admin dapat diakses publik | Screenshot `404 Not Found` vs halaman `Login Admin` |
| Koneksi Database Produksi & `.env` | Muncul pesan `Koneksi database gagal` karena `DB_PASS` belum memakai password MySQL hosting dan urutan `declare(strict_types=1)` di `config/database.php` | Memperbaiki parser `.env` pada `config/database.php` dan mengisi `DB_PASS` dengan password MySQL dari panel InfinityFree | Autentikasi admin (`admin@mua.local`) berhasil terhubung ke database produksi dan masuk ke Dashboard Admin | Screenshot `Koneksi database gagal` vs `Admin Dashboard` |
| Penanganan Error Autentikasi & Keamanan | Perlu memastikan login gagal tidak membocorkan informasi akun maupun stack trace di server online | Mengatur `APP_DEBUG=false` di `.env` produksi dan menguji login dengan password salah | Sistem menolak akses dengan pesan generik `"Email atau password admin tidak sesuai."` tanpa detail teknis | Screenshot pengujian login password salah di browser |