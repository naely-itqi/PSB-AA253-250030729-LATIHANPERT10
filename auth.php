<?php
define('API_KEY', 'abc123'); // Kunci tetap untuk GET

function sendResponse(int $status, $data = null): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function authApiKey(): void {
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key)) {
        sendResponse(401, ['error' => 'API key tidak valid']);
    }
}

function authToken(PDO $pdo): void {
    $h = $_SERVER['HTTP_AUTHORIZATION'] 
         ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
         ?? (function_exists('apache_request_headers') ? (apache_request_headers()['Authorization'] ?? '') : '');

    if (!preg_match('/^Bearer\s+(\w+)$/', $h, $mt)) {
        sendResponse(401, ['error' => 'Token tidak ada']);
    }

    $st = $pdo->prepare("SELECT 1 FROM api_tokens WHERE token = ? AND expired_at > NOW()");
    $st->execute([$mt[1]]);
    if (!$st->fetch()) {
        sendResponse(401, ['error' => 'Token tidak valid atau kedaluwarsa']);
    }
}
?>
