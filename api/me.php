<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/auth.php';

function getDatabaseConnection(): PDO
{
    if (function_exists('db')) {
        return db();
    }
    if (function_exists('getConnection')) {
        return getConnection();
    }
    if (function_exists('getDb')) {
        return getDb();
    }
    if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
        return $GLOBALS['pdo'];
    }

    throw new RuntimeException('Fungsi koneksi PDO tidak ditemukan di config/database.php');
}

try {
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
        header('Allow: GET');
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method tidak diizinkan. Gunakan GET.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $authUser = requireLogin();
    $userId = 0;

    if (is_array($authUser)) {
        $userId = (int) ($authUser['id'] ?? $authUser['user_id'] ?? 0);
    }
    if ($userId <= 0 && isset($_SESSION['user_id'])) {
        $userId = (int) $_SESSION['user_id'];
    }
    if ($userId <= 0 && isset($_SESSION['user']['id'])) {
        $userId = (int) $_SESSION['user']['id'];
    }

    if ($userId <= 0) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Silakan login',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'User tidak ditemukan',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Hapus field sensitif agar tidak pernah ikut terkirim
    unset($user['password_hash'], $user['password']);

    $profile = [
        'id' => (int) $user['id'],
    ];

    if (array_key_exists('name', $user)) {
        $profile['name'] = $user['name'];
    } elseif (array_key_exists('nama', $user)) {
        $profile['name'] = $user['nama'];
    }

    if (array_key_exists('email', $user)) {
        $profile['email'] = $user['email'];
    }
    if (array_key_exists('role', $user)) {
        $profile['role'] = $user['role'];
    }
    if (array_key_exists('created_at', $user)) {
        $profile['created_at'] = $user['created_at'];
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $profile,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Terjadi kesalahan internal pada server',
    ], JSON_UNESCAPED_UNICODE);
}