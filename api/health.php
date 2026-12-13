<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/middleware.php';
securityHeaders();
header('Content-Type: application/json; charset=utf-8');
http_response_code(200);
echo json_encode([
    'status' => 'ok',
    'success' => true,
    'message' => 'API is running',
    'time' => date(DATE_ATOM)
], JSON_UNESCAPED_UNICODE);
