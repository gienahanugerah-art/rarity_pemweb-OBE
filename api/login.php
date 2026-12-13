<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/session.php';

startSecureSession();

try {
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method tidak diizinkan. Gunakan POST.',
        ]);
        exit;
    }

    $rawBody = file_get_contents('php://input');
    $data = json_decode((string) $rawBody, true);

    if (!is_array($data)) {
        if (!empty($_POST)) {
            $data = $_POST;
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Body request harus berupa JSON object atau form data yang valid.',
            ]);
            exit;
        }
    }

    $email = trim((string) ($data['email'] ?? ''));
    $password = (string) ($data['password'] ?? '');

    if ($email === '' || $password === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Email dan password wajib diisi dengan format yang valid.',
        ]);
        exit;
    }

    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT id, nama, email, password_hash, role FROM users WHERE email = :email LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Email atau password salah',
        ]);
        exit;
    }

    // Regenerasi session ID untuk mencegah session fixation
    session_regenerate_id(true);

    // Simpan data minimum yang dibutuhkan ke session
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['role'] = (string) $user['role'];

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Login berhasil',
        'data' => [
            'id' => (int) $user['id'],
            'nama' => (string) $user['nama'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ],
    ]);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Terjadi kesalahan internal pada server',
    ]);
}