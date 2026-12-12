<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

cek_akses(['admin']);

header('Content-Type: application/json; charset=utf-8');

$type = $_GET['type'] ?? '';
$id   = trim($_GET['id'] ?? '');

if (!db_ready() || $id === '') {
    echo json_encode([]);
    exit;
}

switch ($type) {
    case 'kota':
        $rows = db_fetch_all('SELECT id, name FROM kota WHERE province_id = ? ORDER BY name ASC', [$id]);
        break;
    case 'kecamatan':
        $rows = db_fetch_all('SELECT id, name FROM kecamatan WHERE regency_id = ? ORDER BY name ASC', [$id]);
        break;
    case 'desa':
        $rows = db_fetch_all('SELECT id, name FROM desa WHERE district_id = ? ORDER BY name ASC', [$id]);
        break;
    default:
        $rows = [];
}

echo json_encode($rows);
