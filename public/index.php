
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/') {
    echo json_encode([
        'app' => 'Baazaaro Pro',
        'message' => 'PHP Backend Successfully Running'
    ]);
    exit;
}

if ($path === '/health') {
    echo json_encode([
        'status' => 'ok',
        'php' => PHP_VERSION,
        'app' => 'Baazaaro Pro'
    ]);
    exit;
}

http_response_code(404);

echo json_encode([
    'error' => 'Not Found'
]);
  
