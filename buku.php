<?php
header("Content-Type: application/json; charset=UTF-8");
require 'config/Database.php';
require 'models/Buku.php';
require 'auth.php'; 

function handleGet($m, $id) {
    if ($id === null) sendResponse(200, $m->semua());
    $row = $m->cari($id);
    if ($row) sendResponse(200, $row);
    sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
}

function handlePost($m, $b) {
    foreach (['judul', 'penulis'] as $f) {
        if (empty($b[$f])) {
            sendResponse(400, ['error' => "$f wajib diisi"]);
        }
    }
    if (empty($b['tahun']) || !preg_match('/^\d{4}$/', (string)$b['tahun'])) {
        sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
    }
    try {
        $new = $m->tambah($b);
        sendResponse(201, ['id' => $new, 'pesan' => 'Data buku dibuat']);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada database']);
    }
}

function handlePut($m, $id, $b) {
    if (!$id || !$m->cari($id)) {
        sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
    }
    foreach (['judul', 'penulis'] as $f) {
        if (empty($b[$f])) {
            sendResponse(400, ['error' => "$f wajib diisi"]);
        }
    }
    if (empty($b['tahun']) || !preg_match('/^\d{4}$/', (string)$b['tahun'])) {
        sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
    }
    try {
        $m->ubah($id, $b);
        sendResponse(200, ['pesan' => 'Data buku diubah']);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada database']);
    }
}

function handleDelete($m, $id) {
    if (!$id || !$m->cari($id)) {
        sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
    }
    try {
        $m->hapus($id);
        sendResponse(200, ['pesan' => 'Data buku dihapus']);
    } catch (PDOException $e) {
        sendResponse(500, ['error' => 'Terjadi kesalahan pada database']);
    }
}

$pdo  = (new Database)->connect();
$m    = new Buku($pdo);
$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$body = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        authApiKey(); 
        handleGet($m, $id);
        break;
    case 'POST':
        authToken($pdo); 
        handlePost($m, $body);
        break;
    case 'PUT':
        authToken($pdo); 
        handlePut($m, $id, $body);
        break;
    case 'DELETE':
        authToken($pdo); 
        handleDelete($m, $id);
        break;
    default:
        sendResponse(405, ['error' => 'Method tidak diizinkan']);
}
?>
