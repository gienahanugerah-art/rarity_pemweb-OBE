<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/auth.php';
require_once dirname(__DIR__) . '/src/csrf.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // 1. Handle Method GET (GET by ID & GET collection dari tabel alat)
    if ($method === 'GET') {
        requireLogin(); // viewer, petugas, admin (wajib login)[cite: 27, 31]

        if (array_key_exists('id', $_GET)) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Parameter id harus berupa bilangan bulat positif'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $stmt = db()->prepare(
                'SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
                 FROM alat
                 WHERE id = :id'
            );
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();

            if (!$row) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'error' => 'Data alat tidak ditemukan'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $row
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Filter opsional: kategori & kondisi
        $kategoriFilter = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : '';
        $kondisiFilter  = isset($_GET['kondisi']) ? trim((string) $_GET['kondisi']) : '';

        $allowedKondisi = ['Baik', 'Perlu Cek', 'Rusak'];
        if ($kondisiFilter !== '' && !in_array($kondisiFilter, $allowedKondisi, true)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Parameter kondisi tidak valid (gunakan: Baik, Perlu Cek, atau Rusak)'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Pagination opsional: page (default 1) & limit (default 10, max 50)
        $hasPage  = array_key_exists('page', $_GET);
        $hasLimit = array_key_exists('limit', $_GET);

        $page = 1;
        if ($hasPage) {
            $page = filter_var($_GET['page'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($page === false) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Parameter page harus berupa bilangan bulat positif (>= 1)'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }

        $limit = 10;
        if ($hasLimit) {
            $limit = filter_var($_GET['limit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
            if ($limit === false) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Parameter limit harus berupa bilangan bulat 1 sampai 50'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }

        $whereClauses = [];
        $params = [];

        if ($kategoriFilter !== '') {
            $whereClauses[] = 'kategori = :kategori';
            $params['kategori'] = $kategoriFilter;
        }

        if ($kondisiFilter !== '') {
            $whereClauses[] = 'kondisi = :kondisi';
            $params['kondisi'] = $kondisiFilter;
        }

        $whereSql = $whereClauses ? (' WHERE ' . implode(' AND ', $whereClauses)) : '';

        // Hitung total data sesuai filter
        $countStmt = db()->prepare("SELECT COUNT(*) FROM alat{$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = $total > 0 ? (int) ceil($total / $limit) : 1;
        $offset = ($page - 1) * $limit;

        // Ambil data terfilter + pagination
        $sql = "SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
                FROM alat{$whereSql}
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $rows,
            'meta' => [
                'page' => (int) $page,
                'limit' => (int) $limit,
                'total' => $total,
                'total_pages' => $totalPages
            ]
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. Handle Method POST (Menambah data baru dengan validasi)
    if ($method === 'POST') {
        requireRole(['admin', 'petugas']); // hanya admin & petugas[cite: 28, 31]
        requireCsrf();

        try {
            $payload = json_decode(
                file_get_contents('php://input'),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Format JSON tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Body JSON harus berupa object'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $nama = trim((string) ($payload['nama'] ?? ''));
        $kategori = trim((string) ($payload['kategori'] ?? 'Umum'));
        $kondisi = trim((string) ($payload['kondisi'] ?? 'Baik'));
        $jumlah = filter_var($payload['jumlah'] ?? null, FILTER_VALIDATE_INT);

        if ($nama === '' || mb_strlen($nama) > 100 || $jumlah === false || $jumlah < 0) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'error' => 'Data tidak valid (Nama wajib, maksimal 100 karakter, jumlah >= 0)'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $kategoriFinal = $kategori !== '' ? $kategori : 'Umum';
        $kondisiFinal = in_array($kondisi, ['Baik', 'Perlu Cek', 'Rusak'], true) ? $kondisi : 'Baik';

        $stmt = db()->prepare(
            'INSERT INTO alat (nama, kategori, jumlah, kondisi)
             VALUES (:nama, :kategori, :jumlah, :kondisi)'
        );
        $stmt->execute([
            'nama' => $nama,
            'kategori' => $kategoriFinal,
            'jumlah' => $jumlah,
            'kondisi' => $kondisiFinal,
        ]);

        $newId = (int) db()->lastInsertId();

        $selectStmt = db()->prepare(
            'SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
             FROM alat
             WHERE id = :id'
        );
        $selectStmt->execute(['id' => $newId]);
        $createdRow = $selectStmt->fetch();

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $createdRow
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 3. Handle Method PUT & PATCH (Update data berdasarkan ID tervalidasi)
    if ($method === 'PUT' || $method === 'PATCH') {
        requireRole(['admin', 'petugas']); // hanya admin & petugas[cite: 28, 31]
        requireCsrf();

        $rawId = $_GET['id'] ?? null;
        $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Parameter id pada query (?id=...) wajib berupa bilangan bulat positif'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        try {
            $payload = json_decode(
                file_get_contents('php://input'),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Format JSON tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Body JSON harus berupa object'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $checkStmt = db()->prepare(
            'SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
             FROM alat
             WHERE id = :id'
        );
        $checkStmt->execute(['id' => $id]);
        $existing = $checkStmt->fetch();

        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Data alat tidak ditemukan'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $nama = array_key_exists('nama', $payload)
            ? trim((string) $payload['nama'])
            : (string) $existing['nama'];

        $kategori = array_key_exists('kategori', $payload)
            ? trim((string) $payload['kategori'])
            : (string) $existing['kategori'];

        $kondisi = array_key_exists('kondisi', $payload)
            ? trim((string) $payload['kondisi'])
            : (string) $existing['kondisi'];

        if (array_key_exists('jumlah', $payload)) {
            $jumlah = filter_var($payload['jumlah'], FILTER_VALIDATE_INT);
        } else {
            $jumlah = (int) $existing['jumlah'];
        }

        if (
            $nama === '' || mb_strlen($nama) > 100 ||
            $kategori === '' || mb_strlen($kategori) > 60 ||
            $jumlah === false || $jumlah < 0 ||
            !in_array($kondisi, ['Baik', 'Perlu Cek', 'Rusak'], true)
        ) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'error' => 'Data tidak valid (nama wajib <=100 karakter, kategori wajib <=60 karakter, jumlah integer >= 0, kondisi: Baik/Perlu Cek/Rusak)'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $updateStmt = db()->prepare(
            'UPDATE alat
             SET nama = :nama,
                 kategori = :kategori,
                 jumlah = :jumlah,
                 kondisi = :kondisi,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $updateStmt->execute([
            'nama' => $nama,
            'kategori' => $kategori,
            'jumlah' => $jumlah,
            'kondisi' => $kondisi,
            'id' => $id,
        ]);

        $afterStmt = db()->prepare(
            'SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
             FROM alat
             WHERE id = :id'
        );
        $afterStmt->execute(['id' => $id]);
        $updatedRow = $afterStmt->fetch();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
            'data' => $updatedRow
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 4. Handle Method DELETE (Hapus data dengan pemeriksaan existence)
    if ($method === 'DELETE') {
        requireRole(['admin']); // hanya admin[cite: 28, 31]
        requireCsrf();

        $rawId = $_GET['id'] ?? null;
        $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Parameter id pada query (?id=...) wajib berupa bilangan bulat positif'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $checkStmt = db()->prepare(
            'SELECT id, nama, kategori, jumlah, kondisi, created_at, updated_at
             FROM alat
             WHERE id = :id'
        );
        $checkStmt->execute(['id' => $id]);
        $existing = $checkStmt->fetch();

        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Data alat tidak ditemukan'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $deleteStmt = db()->prepare('DELETE FROM alat WHERE id = :id');
        $deleteStmt->execute(['id' => $id]);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Data berhasil dihapus',
            'data' => $existing
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 5. Handle Method Lain yang Belum Didukung
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method tidak diizinkan.'
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Terjadi kesalahan internal pada server'
    ], JSON_UNESCAPED_UNICODE);
}