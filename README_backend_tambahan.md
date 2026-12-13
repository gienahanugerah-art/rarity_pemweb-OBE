
---

## Update Modul 9 - Backend PHP 8.4 dan REST API

### Konfigurasi Environment dan Cara Menjalankan
- **Server lokal:** Laragon 5 (Apache) dengan PHP 8.4 aktif (cek dengan `php -v` di Terminal Laragon).
- **Document root:** `C:\laragon\www\pemweb-obe`.
- **Composer:** dipakai untuk mengelola dependency (`composer init`, `composer validate`, `composer audit`). `composer.json` tercatat di Git; folder `/vendor/` tidak di-commit.
- **Environment:** salin `.env.example` menjadi `.env`, lalu sesuaikan nilainya. File `.env` tidak boleh di-commit karena sudah tercantum di `.gitignore`.
- **Menjalankan:** buka Laragon, klik **Start All**, lalu akses `http://localhost/pemweb-obe/api/health.php`.

### Dokumentasi Endpoint

#### 1. Health Check
- **URL:** `/api/health.php`
- **Method:** `GET`
- **Deskripsi:** memeriksa bahwa server dan PHP berjalan.
- **Response 200 OK:**

```json
{
  "status": "ok",
  "success": true,
  "message": "API is running",
  "time": "2026-10-27T19:06:26+08:00"
}
```

#### 2. Daftar Alat
- **URL:** `/api/alats.php`
- **Method:** `GET`
- **Response 200 OK:**

```json
{
  "success": true,
  "data": [
    { "id": 1, "nama": "Router", "jumlah": 4 },
    { "id": 2, "nama": "Multimeter", "jumlah": 6 }
  ]
}
```

#### 3. Tambah Alat
- **URL:** `/api/alats.php`
- **Method:** `POST`
- **Header:** `Content-Type: application/json`
- **Body:**

```json
{ "nama": "Multimeter Digital", "jumlah": 5 }
```

| Kondisi | Status | Contoh response |
|---|---|---|
| Data valid | 201 Created | `{"success": true, "message": "Data berhasil ditambahkan", "data": {...}}` |
| JSON rusak atau bukan object | 400 Bad Request | `{"success": false, "error": "Format JSON tidak valid"}` |
| Aturan bisnis dilanggar (nama kosong, lebih dari 100 karakter, jumlah bukan bilangan bulat >= 0) | 422 Unprocessable Content | `{"success": false, "error": "Data tidak valid (...)"}` |

#### 4. Method Lain
Method selain GET dan POST (misalnya `DELETE`) menghasilkan **405 Method Not Allowed** dengan header `Allow: GET, POST`.
