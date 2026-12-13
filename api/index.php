<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/middleware.php';
jsonMiddleware();

http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Go Find Your MUA API',
    'endpoints' => [
        ['method' => 'GET', 'path' => '/api/health.php'],
        ['method' => 'GET', 'path' => '/api/alats.php'],
        ['method' => 'POST', 'path' => '/api/alats.php']
    ]
], JSON_UNESCAPED_UNICODE);
