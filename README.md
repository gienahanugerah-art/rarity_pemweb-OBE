# Go Find Your MUA

Direktori dan sistem booking jasa Make Up Artist (MUA) di Tarakan. Proyek individu mata kuliah **Pemrograman Web** (26TJ453127), Program Studi Sarjana Teknik Komputer, Universitas Borneo Tarakan. Proyek dikembangkan bertahap dari Modul 1 sampai Modul 14 dengan pendekatan *Outcome-Based Education* (OBE).

## Identitas

| | |
|---|---|
| Nama | Gienah Anugerah |
| NPM | 2440304026 |
| Mata kuliah | Pemrograman Web (3 SKS, Semester 5) |
| Repository | https://github.com/gienahanugerah-art/rarity_pemweb-OBE |
| URL aplikasi online | https://gofindyourmua.infinityfreeapp.com |
| Status | Selesai (Modul 14: pengujian dan publikasi) |

## Daftar Isi
1. [Deskripsi Proyek](#deskripsi-proyek)
2. [Teknologi](#teknologi)
3. [Struktur Proyek](#struktur-proyek)
4. [Cara Menjalankan](#cara-menjalankan)
5. [Perjalanan Modul 1 sampai 14](#perjalanan-modul-1-sampai-14)
6. [Dokumentasi API](#dokumentasi-api)
7. [Autentikasi dan Hak Akses](#autentikasi-dan-hak-akses)
8. [Keamanan](#keamanan)
9. [Pengujian dan Publikasi](#pengujian-dan-publikasi)
10. [Penggunaan AI](#penggunaan-ai)

## Deskripsi Proyek
Go Find Your MUA menghubungkan pelanggan dengan MUA terpilih di Tarakan: pelanggan dapat melihat daftar MUA, mencari dan memfilter, melihat detail, lalu mengisi form booking. Di sisi server tersedia REST API untuk mengelola data (alat/inventaris) dengan basis data MySQL, autentikasi berbasis session, dan pembatasan hak akses per peran.

> Catatan: data MUA pada halaman ini adalah data contoh untuk keperluan tugas akademik dan merujuk pada akun publik di Instagram sebagai referensi. Informasi lokasi bersifat perkiraan.

## Teknologi
- **Front-end:** HTML5 semantik, CSS3 (Flexbox, Grid, custom properties), JavaScript Vanilla (DOM, event, Web Storage, Fetch API)
- **Back-end:** PHP (strict types), PDO, REST API berformat JSON
- **Basis data:** MySQL/MariaDB
- **Server lokal:** Laragon 5 (Apache)
- **Hosting produksi:** InfinityFree (Apache/PHP + MySQL)
- **Alat bantu:** Git dan GitHub, Composer, Thunder Client, Lighthouse
- **CI (opsional):** GitHub Actions (pemeriksaan sintaks PHP)

## Struktur Proyek

```text
pemweb-obe/
├── api/            # endpoint REST (health, login, logout, me, alats)
├── config/         # koneksi database (db())
├── css/            # styles.css
├── data/           # data JSON (mock/fallback)
├── database/       # skema SQL dan skrip seed
├── docs/           # dokumentasi API dan publikasi (DEPLOYMENT.md)
├── js/             # app.js, testimoni.js, dashboard.js, dll.
├── src/            # helper PHP (middleware, session, auth)
├── .env.example    # contoh konfigurasi (tanpa secret)
├── .gitignore
├── composer.json
├── index.html
├── admin.php
├── AI_USAGE_LOG.md
├── TEST_PLAN.md    # rencana dan hasil pengujian (Modul 14)
└── README.md
```
## Cara Menjalankan
1. Pasang **Laragon 5** dan pastikan PHP aktif (cek dengan `php -v` di Terminal Laragon).
2. Simpan proyek di `C:\laragon\www\pemweb-obe` (atau `D:\laragon\www\pemweb-obe`).
3. Buka Laragon, klik **Start All** (Apache dan MySQL).
4. Buat database `pemweb_obe` lalu impor skema (`database/*.sql`) lewat HeidiSQL atau phpMyAdmin.
5. Salin `.env.example` menjadi `.env`, lalu sesuaikan nilainya. File `.env` tidak boleh di-commit.
6. Buat akun demo dengan `php database/seed_user.php` (jalankan dari Terminal Laragon).
7. Buka `http://localhost/pemweb-obe/`. Pengujian selalu lewat URL `localhost`, bukan `file://`.

## Perjalanan Modul 1 sampai 14

| Modul | Topik | Hasil utama |
|---|---|---|
| 1 | Lingkungan pengembangan | Laragon 5, PHP, VS Code, Git/GitHub, repository dan struktur awal proyek |
| 2 | HTML5 semantik dan form | Halaman beranda dengan `header`, `nav`, `main`, `section`, `article`, `form`, `footer`; form booking |
| 3 | CSS responsif | Layout Flexbox/Grid, custom properties, tema terang/gelap, breakpoint 768 px |
| 4 | Logika JavaScript | Fungsi, array dan object, array method (`map`, `filter`, `find`, `reduce`), penanganan error |
| 5 | DOM, event, Web Storage | Filter, pencarian, detail MUA, batas tampilan, tema, penyimpanan preferensi |
| 6 | Form, validasi, aksesibilitas | Validasi form booking, pesan error aksesibel, fokus ke error pertama |
| 7 | Fetch API dan JSON | Mini dashboard dari `data/mua.json`, loading/success/error state, tombol retry |
| 8 | PTS | Dikerjakan pada proyek terpisah (Glow Shelf) |
| 9 | PHP dan REST API | Endpoint `health.php` dan `alats.php`, Composer, `.env`, middleware |
| 10 | Basis data | MySQL, koneksi PDO, tabel `alat` dan `users` |
| 11 | CRUD full-stack | CRUD `alat` end-to-end, validasi, filter dan pagination, `docs/api.md` |
| 12 | Autentikasi dan otorisasi | Login/logout, session, hashing password, RBAC tiga peran |
| 13 | Keamanan | Security review OWASP, perbaikan temuan, dependency audit |
| 14 | Pengujian dan publikasi | Test plan, audit Lighthouse, perbaikan kualitas, deploy online, CI |

### Modul 1: Fondasi Lingkungan
Server lokal memakai Laragon 5 dengan PHP, proyek diakses melalui `http://localhost/pemweb-obe/`. Seluruh perubahan dicatat dengan Git dan dikirim ke GitHub.

### Modul 2: HTML5 Semantik
- Struktur: `header`, `nav`, `main`, 4 `section`, 3 `article`, `footer`.
- Hierarki heading logis (h1 → h2 → h3), teks `alt` deskriptif pada gambar.
- Form booking dengan label terhubung ke input (`for`/`id`).
- Navigasi dapat dipakai penuh dengan keyboard (Tab).
- Data MUA memakai referensi bisnis nyata di Tarakan.

### Modul 3: CSS Responsif
- Layout dengan Flexbox dan CSS Grid, desain mobile-first.
- Custom properties (`--brand`, `--surface`, `--text`, dan lainnya) dengan varian tema gelap.
- Gaya fokus keyboard (`:focus-visible`) dan skip link.

### Modul 4: Logika JavaScript
Data MUA dan testimoni diolah dengan array method (misalnya penyaringan rating, rata-rata rating, pencarian berdasarkan id) dan penanganan error dengan `try/catch`.

### Modul 5: DOM, Event, dan Web Storage

**State yang digunakan:**
- Filter aktif (Semua/Tersedia/Tidak Tersedia), disimpan sementara di memori saat tombol filter diklik.
- `theme`: preferensi terang/gelap, disimpan di `localStorage`.
- `limitMUA`: jumlah maksimal kartu MUA yang ditampilkan, disimpan di `localStorage`.

**Alur event:**
1. Klik tombol filter → event `click` → data MUA disaring sesuai status → `renderMUA()` memperbarui tampilan.
2. Mengetik di kotak pencarian → event `input` → data disaring berdasarkan nama → `renderMUA()` dipanggil ulang.
3. Klik tombol "Detail" → *event delegation* di container `#mua-list` → `closest('[data-detail]')` menemukan tombol yang diklik → detail ditampilkan di `#detail-mua`.
4. Mengubah dropdown "Tampilkan maksimal" → event `change` → pilihan disimpan ke `localStorage` → tampilan dirender ulang sesuai limit.
5. Klik "Ganti Tema" → event `click` → tema di-toggle dan disimpan.
6. Saat halaman dimuat ulang, preferensi `theme` dan `limitMUA` dibaca kembali dari `localStorage` sebelum render pertama.

**Keamanan DOM:** seluruh rendering data memakai `createElement` dan `textContent`, bukan `innerHTML`, untuk mencegah risiko XSS.

### Modul 6: Form dan Validasi
Form booking divalidasi di sisi client dengan pesan error yang tampil dekat field, `aria-describedby`, `aria-live`, `aria-invalid`, dan fokus otomatis ke error pertama.

| Field | Aturan |
|---|---|
| Nama Lengkap | Wajib, minimal 3 karakter |
| Email | Wajib, format email valid |
| Nomor Telepon/WhatsApp | Wajib, hanya angka, minimal 10 digit |
| Pilih MUA | Wajib, harus ada di daftar MUA valid |
| Tipe Makeup | Wajib, harus ada di daftar tipe valid |
| Tanggal Acara | Wajib, tidak boleh sebelum hari ini |
| Bukti Pembayaran DP | Opsional (gambar atau PDF) |
| Catatan Tambahan | Opsional, maksimal 200 karakter |

Input dinormalisasi sebelum divalidasi (`trim`, `toLowerCase`). Validasi client-side hanya untuk kenyamanan; validasi server-side tetap wajib.

### Modul 7: Fetch API dan JSON
Mini dashboard mengambil data dari `data/mua.json` dengan `fetch` dan `async/await`, menampilkan state loading, sukses, dan error, serta tombol "Coba Lagi" saat request gagal. Dokumentasi endpoint: `GET ./data/mua.json` (daftar MUA: id, nama, layanan, harga, status).

### Modul 9: Backend PHP dan REST API
- Server: Laragon 5 (Apache) dengan PHP; document root `pemweb-obe`.
- `GET /api/health.php` untuk memeriksa API; `GET/POST /api/alats.php` dengan response JSON dan status code yang konsisten (200, 201, 400, 422, 405).
- Composer (`composer.json`), `.env` untuk konfigurasi lokal, dan `.env.example` sebagai template tanpa secret. File `.env` dan `/vendor/` ada di `.gitignore`.
- `src/middleware.php`: fungsi middleware JSON yang dijalankan di awal sebelum routing.

### Modul 10: Basis Data
Database `pemweb_obe` dengan koneksi PDO melalui `config/database.php` (fungsi `db()`), memakai prepared statement.

| Tabel | Kolom utama |
|---|---|
| `alat` | id, nama, kategori, jumlah, kondisi (Baik/Perlu Cek/Rusak), created_at, updated_at |
| `users` | id, nama, email, password_hash, role (admin/petugas/viewer), created_at |

### Modul 11: CRUD Full-Stack
CRUD lengkap untuk resource `alat` dari UI ke API dan database, dengan validasi server-side, prepared statement, `404` bila id tidak ada, serta filter (`kategori`, `kondisi`) dan pagination (`page`, `limit`, maksimal 50). Error internal dicatat di log server dan client hanya menerima pesan umum.

### Modul 12: Autentikasi dan Otorisasi
Lihat bagian [Autentikasi dan Hak Akses](#autentikasi-dan-hak-akses).

### Modul 13: Keamanan
Lihat bagian [Keamanan](#keamanan).

### Modul 14: Pengujian dan Publikasi
Lihat bagian [Pengujian dan Publikasi](#pengujian-dan-publikasi).

## Dokumentasi API
Basis URL lokal: `http://localhost/pemweb-obe/api/`. Semua response berformat JSON (`Content-Type: application/json; charset=utf-8`).

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/health.php` | Memeriksa API dan PHP | 200 |
| POST | `/login.php` | Login (email dan password) | 200, 400, 401, 405, 500 |
| POST | `/logout.php` | Logout (hancurkan session) | 200, 405 |
| GET | `/me.php` | Profil user login (tanpa password_hash) | 200, 401 |
| GET | `/alats.php` | Daftar alat; `?id=`, `?kategori=`, `?kondisi=`, `?page=`, `?limit=` | 200, 400, 401, 404 |
| POST | `/alats.php` | Tambah alat | 201, 400, 401, 403, 422 |
| PUT/PATCH | `/alats.php?id=` | Ubah alat | 200, 400, 401, 403, 404, 422 |
| DELETE | `/alats.php?id=` | Hapus alat | 200, 400, 401, 403, 404 |

Contoh response sukses `GET /alats.php`:
```json
{
  "success": true,
  "data": [
    { "id": 2, "nama": "Puff Cushion", "kategori": "Aplikasi Wajah", "jumlah": 2, "kondisi": "Baik" }
  ],
  "meta": { "page": 1, "limit": 10, "total": 1, "total_pages": 1 }
}