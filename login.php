<?php
header("Content-Type: application/json; charset=UTF-8");
require 'config/Database.php';
require 'auth.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, ['error' => 'Method tidak diizinkan']);
}

$pdo = (new Database)->connect();
$b   = json_decode(file_get_contents('php://input'), true) ?? [];

$st = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$st->execute([$b['username'] ?? '']);
$u = $st->fetch(PDO::FETCH_ASSOC);

if (!$u || !password_verify($b['password'] ?? '', $u['password'])) {
    sendResponse(401, ['error' => 'Login gagal']);
}

$token = bin2hex(random_bytes(32));
$pdo->prepare("INSERT INTO api_tokens (token, user_id, expired_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))")
    ->execute([$token, $u['id']]);

sendResponse(200, ['token' => $token]);
?>
