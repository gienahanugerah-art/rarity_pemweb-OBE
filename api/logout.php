<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/src/session.php';

startSecureSession();

try {
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method tidak diizinkan. Gunakan POST untuk logout.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 1. Kosongkan isi session
    $_SESSION = [];

    // 2. Hapus cookie session bila digunakan
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        $cookieOptions = [
            'expires' => time() - 42000,
            'path' => (string) ($params['path'] ?? '/'),
            'httponly' => (bool) ($params['httponly'] ?? true),
            'samesite' => (string) ($params['samesite'] ?? 'Lax'),
        ];

        if (!empty($params['domain'])) {
            $cookieOptions['domain'] = (string) $params['domain'];
        }
        if (array_key_exists('secure', $params)) {
            $cookieOptions['secure'] = (bool) $params['secure'];
        }

        setcookie(session_name(), '', $cookieOptions);
    }

    // 3. Hancurkan session di server
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Logout berhasil',
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Terjadi kesalahan internal pada server',
    ], JSON_UNESCAPED_UNICODE);
}