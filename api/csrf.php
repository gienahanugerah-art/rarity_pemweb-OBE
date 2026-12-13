<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/src/csrf.php';

requireLogin();

echo json_encode([
    'success' => true,
    'token' => csrfToken()
]);
