<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

$configPath = __DIR__ . '/../config/database.php';
if (file_exists($configPath)) {
    require_once $configPath;
}

// Fallback koneksi jika config/database.php belum mendefinisikan $pdo atau $conn
if (!isset($pdo) && !isset($conn)) {
    $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'pemweb_obe';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') ?: '';

    try {
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Koneksi database gagal: ' . $e->getMessage()]);
        exit;
    }
}

$nama         = trim((string)($_POST['nama'] ?? ''));
$email        = trim((string)($_POST['email'] ?? ''));
$telepon      = trim((string)($_POST['telepon'] ?? ''));
$pilihanMua   = trim((string)($_POST['pilihan_mua'] ?? ''));
$tipeMakeup   = trim((string)($_POST['tipe_makeup'] ?? ''));
$tanggalAcara = trim((string)($_POST['tanggal_acara'] ?? ''));
$catatan      = trim((string)($_POST['catatan'] ?? ''));

if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen(preg_replace('/\D/', '', $telepon)) < 8) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Data identitas (nama, email, atau nomor HP) belum valid.']);
    exit;
}

if ($pilihanMua === '' || $tipeMakeup === '' || $tanggalAcara === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Pilihan MUA, tipe makeup, dan tanggal acara wajib diisi.']);
    exit;
}

$buktiDpPath = null;
if (!empty($_FILES['bukti_dp']) && (int)$_FILES['bukti_dp']['error'] === UPLOAD_ERR_OK) {
    $tmpName = (string)$_FILES['bukti_dp']['tmp_name'];
    $origName = basename((string)$_FILES['bukti_dp']['name']);
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowedExt, true)) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Format bukti DP harus JPG, JPEG, PNG, atau WEBP.']);
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads/bukti-dp';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $safeFileName = 'dp_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetFullPath = $uploadDir . '/' . $safeFileName;

    if (!move_uploaded_file($tmpName, $targetFullPath)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Gagal menyimpan file bukti DP.']);
        exit;
    }

    $buktiDpPath = 'uploads/bukti-dp/' . $safeFileName;
}

try {
    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare(
            'INSERT INTO bookings (nama, email, telepon, pilihan_mua, tipe_makeup, tanggal_acara, bukti_dp, catatan)
             VALUES (:nama, :email, :telepon, :pilihan_mua, :tipe_makeup, :tanggal_acara, :bukti_dp, :catatan)'
        );
        $stmt->execute([
            ':nama'          => $nama,
            ':email'         => $email,
            ':telepon'       => $telepon,
            ':pilihan_mua'   => $pilihanMua,
            ':tipe_makeup'   => $tipeMakeup,
            ':tanggal_acara' => $tanggalAcara,
            ':bukti_dp'      => $buktiDpPath,
            ':catatan'       => $catatan !== '' ? $catatan : null,
        ]);
        $insertId = (int)$pdo->lastInsertId();
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare(
            'INSERT INTO bookings (nama, email, telepon, pilihan_mua, tipe_makeup, tanggal_acara, bukti_dp, catatan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $catatanVal = $catatan !== '' ? $catatan : null;
        $stmt->bind_param(
            'ssssssss',
            $nama,
            $email,
            $telepon,
            $pilihanMua,
            $tipeMakeup,
            $tanggalAcara,
            $buktiDpPath,
            $catatanVal
        );
        $stmt->execute();
        $insertId = (int)$conn->insert_id;
        $stmt->close();
    } else {
        throw new RuntimeException('Objek koneksi database tidak ditemukan.');
    }

    echo json_encode([
        'ok'      => true,
        'id'      => $insertId,
        'message' => "Booking #{$insertId} untuk {$nama} bersama {$pilihanMua} ({$tipeMakeup}, {$tanggalAcara}) berhasil disimpan ke database.",
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Gagal menyimpan booking: ' . $e->getMessage()]);
}