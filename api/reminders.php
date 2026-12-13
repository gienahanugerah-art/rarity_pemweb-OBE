<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$configPath = __DIR__ . '/../config/database.php';
if (file_exists($configPath)) {
    require_once $configPath;
}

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

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $includeUpcoming = isset($_GET['all']) && $_GET['all'] === '1';

    $sql = $includeUpcoming
        ? 'SELECT id, nama, email, telepon, pilihan_mua, tipe_makeup, tanggal_acara, catatan, reminder_sent, reminder_sent_at,
                  DATEDIFF(tanggal_acara, CURDATE()) AS hari_menuju
           FROM bookings
           WHERE tanggal_acara >= CURDATE()
           ORDER BY tanggal_acara ASC, id ASC'
        : 'SELECT id, nama, email, telepon, pilihan_mua, tipe_makeup, tanggal_acara, catatan, reminder_sent, reminder_sent_at,
                  DATEDIFF(tanggal_acara, CURDATE()) AS hari_menuju
           FROM bookings
           WHERE tanggal_acara = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
           ORDER BY id ASC';

    try {
        if (isset($pdo) && $pdo instanceof PDO) {
            $rows = $pdo->query($sql)->fetchAll();
        } elseif (isset($conn) && $conn instanceof mysqli) {
            $res = $conn->query($sql);
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            throw new RuntimeException('Koneksi database tidak tersedia.');
        }

        echo json_encode(['ok' => true, 'data' => $rows]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Gagal memuat data reminder: ' . $e->getMessage()]);
    }
    exit;
}

if ($method === 'POST') {
    $rawInput = file_get_contents('php://input');
    $payload = json_decode($rawInput ?: '', true);
    $id = isset($payload['id']) ? (int)$payload['id'] : (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'ID booking tidak valid.']);
        exit;
    }

    try {
        if (isset($pdo) && $pdo instanceof PDO) {
            $stmt = $pdo->prepare('UPDATE bookings SET reminder_sent = 1, reminder_sent_at = NOW() WHERE id = :id');
            $stmt->execute([':id' => $id]);
        } elseif (isset($conn) && $conn instanceof mysqli) {
            $stmt = $conn->prepare('UPDATE bookings SET reminder_sent = 1, reminder_sent_at = NOW() WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        } else {
            throw new RuntimeException('Koneksi database tidak tersedia.');
        }

        echo json_encode(['ok' => true, 'message' => "Reminder untuk booking #{$id} ditandai sudah terkirim."]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Gagal memperbarui status reminder: ' . $e->getMessage()]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['ok' => false, 'message' => 'Metode tidak diizinkan.']);