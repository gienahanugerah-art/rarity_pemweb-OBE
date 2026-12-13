# Dokumentasi REST API — Go Find Your MUA (`api/alats.php`)

Base URL lokal: `http://localhost/pemweb-obe`
Format pertukaran data: `application/json; charset=utf-8`

## Ringkasan Endpoint

| HTTP Method | Path | Tujuan | Parameter / Request Body | Status Sukses | Status Gagal |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/alats.php` | Mengambil daftar data alat (mendukung filter & pagination) | Query opsional: `kategori` (string), `kondisi` (`Baik` / `Perlu Cek` / `Rusak`), `page` (int `>= 1`, default `1`), `limit` (int `1..50`, default `10`) | `200` (JSON array + `meta`) | `400` (query param tidak valid), `500` (JSON error server) |
| `GET` | `/api/alats.php?id={id}` | Mengambil detail satu data alat berdasarkan `id` | Query `id` (integer positif >= 1) | `200` (JSON object) | `400` (`id` tidak valid), `404` (tidak ditemukan), `500` |
| `POST` | `/api/alats.php` | Menambahkan data alat baru | JSON body: `nama` (wajib, <= 100 char), `kategori` (opsional, default `"Umum"`), `jumlah` (wajib, integer >= 0), `kondisi` (opsional, `"Baik"` / `"Perlu Cek"` / `"Rusak"`) | `201` (JSON object data baru) | `400` (JSON/body tidak valid), `422` (validasi field gagal), `500` |
| `PUT` / `PATCH` | `/api/alats.php?id={id}` | Memperbarui data alat berdasarkan `id` | Query `id` (integer positif >= 1) + JSON body (`nama`, `kategori`, `jumlah`, `kondisi`) | `200` (JSON object data terupdate) | `400` (`id` atau JSON tidak valid), `404` (tidak ditemukan), `422` (validasi gagal), `500` |
| `DELETE` | `/api/alats.php?id={id}` | Menghapus data alat berdasarkan `id` | Query `id` (integer positif >= 1) | `200` (JSON data terhapus) | `400` (`id` tidak valid), `404` (tidak ditemukan), `500` |

## Autentikasi dan Hak Akses

Endpoint pengelolaan data alat menggunakan autentikasi berbasis session. Pengguna harus login terlebih dahulu melalui endpoint `/api/login.php`. Session digunakan untuk mengenali identitas dan role pengguna saat mengakses endpoint tersebut.

### Hak Akses Berdasarkan Role

| HTTP Method | Admin | Petugas | Viewer |
| :--- | :---: | :---: | :---: |
| `GET` | ✓ | ✓ | ✓ |
| `POST` | ✓ | ✓ | ✗ |
| `PUT` / `PATCH` | ✓ | ✓ | ✗ |
| `DELETE` | ✓ | ✗ | ✗ |

Keterangan:
- **Admin:** dapat melihat, menambah, mengubah, dan menghapus data alat.
- **Petugas:** dapat melihat, menambah, dan mengubah data alat.
- **Viewer:** hanya dapat melihat data alat.

Endpoint `GET` mewajibkan pengguna sudah login. Operasi `POST`, `PUT`, dan `PATCH` hanya dapat dilakukan oleh admin dan petugas, sedangkan operasi `DELETE` hanya dapat dilakukan oleh admin.

### Endpoint Autentikasi

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `POST` | `/api/login.php` | Memverifikasi kredensial dan memulai session pengguna. |
| `GET` | `/api/me.php` | Memeriksa status login dan informasi pengguna aktif. |
| `POST` | `/api/logout.php` | Mengakhiri session pengguna. |

---

## Detail Spesifikasi & Contoh Response

### 1. `GET /api/alats.php` — Daftar Semua Data
* **Tujuan:** Menampilkan daftar data pada tabel `alat` diurutkan dari `id` terbaru (`ORDER BY id DESC`), dengan dukungan filter dan pagination opsional.
* **Parameter / Request Body:** Query string opsional:
  * `kategori` — filter persis berdasarkan nama kategori (contoh: `?kategori=Aplikasi%20Wajah`).
  * `kondisi` — filter berdasarkan kondisi (`Baik`, `Perlu Cek`, atau `Rusak`).
  * `page` — nomor halaman, bilangan bulat `>= 1` (default `1`).
  * `limit` — jumlah data per halaman, bilangan bulat `1` sampai `50` (default `10`).
* **Contoh Response Sukses (`200 OK`):**
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 5,
        "nama": "Beauty Blender",
        "kategori": "Aplikasi Wajah",
        "jumlah": 2,
        "kondisi": "Baik",
        "created_at": "2026-11-22 15:54:59",
        "updated_at": "2026-11-22 15:54:59"
      }
    ],
    "meta": {
      "page": 1,
      "limit": 10,
      "total": 1,
      "total_pages": 1
    }
  }
