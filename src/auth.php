<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

function sendAuthJson(int $statusCode, string $message): never
{
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
    }

    echo json_encode([
        'success' => false,
        'error' => $message,
    ]);
    exit;
}

function requireLogin(): int
{
    startSecureSession();

    $rawUserId = $_SESSION['user_id'] ?? null;
    $userId = filter_var($rawUserId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($userId === false) {
        sendAuthJson(401, 'Silakan login');
    }

    return (int) $userId;
}

function requireRole(array $roles): void
{
    requireLogin();

    $currentRole = (string) ($_SESSION['role'] ?? '');
    if ($currentRole === '' || !in_array($currentRole, $roles, true)) {
        sendAuthJson(403, 'Akses ditolak');
    }
}