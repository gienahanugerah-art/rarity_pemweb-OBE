<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function csrfToken(): string
{
    startSecureSession();

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf'];
}

function requireCsrf(): void
{
    startSecureSession();

    $known = (string) ($_SESSION['csrf'] ?? '');
    $sent = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if ($known === '' || !hash_equals($known, $sent)) {
        sendAuthJson(403, 'Permintaan tidak valid');
    }
}
