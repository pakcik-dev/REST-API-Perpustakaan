<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Resource.php';
require_once __DIR__ . '/auth.php';

function sendResponse(int $status, $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function idValid($value): bool {
    return (is_int($value) || is_string($value))
        && filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>2147483647]]) !== false;
}
function validasi(string $resource, array $d, PDO $db): void {
    $fields = [
        'buku' => ['judul', 'penulis', 'tahun'],
        'anggota' => ['nama', 'email'],
        'peminjaman' => ['buku_id', 'anggota_id', 'tgl_pinjam']
    ];
    foreach ($fields[$resource] as $f) {
        if (!isset($d[$f]) || (is_string($d[$f]) && trim($d[$f]) === '')) {
            sendResponse(400, ['error' => "$f wajib diisi"]);
        }
    }
    if ($resource === 'buku') {
        if (!is_string($d['judul']) || !is_string($d['penulis'])) {
            sendResponse(400, ['error'=>'Judul dan penulis harus berupa teks']);
        }
        if ((!is_int($d['tahun']) && !is_string($d['tahun'])) ||
            !preg_match('/^[0-9]{4}$/D', (string)$d['tahun']) ||
            ((int)$d['tahun'] !== 0 && ((int)$d['tahun'] < 1901 || (int)$d['tahun'] > 2155))) {
            sendResponse(422, ['error'=>'Tahun harus 4 digit dan sesuai rentang YEAR MySQL']);
        }
    } elseif ($resource === 'anggota') {
        if (!is_string($d['nama']) || !is_string($d['email']) ||
            !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            sendResponse(400, ['error'=>'Nama atau email tidak valid']);
        }
    } else {
        foreach (['buku_id'=>'buku', 'anggota_id'=>'anggota'] as $f=>$table) {
            if (!idValid($d[$f]) || !(new Resource($db, $table))->cari((int)$d[$f])) {
                sendResponse(400, ['error'=>"$f tidak valid atau tidak ditemukan"]);
            }
        }
        $date = $d['tgl_pinjam'];
        if (!is_string($date) || !preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)
            || (int)$parts[1] < 1000 || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
            sendResponse(400, ['error'=>'Tanggal pinjam harus valid (YYYY-MM-DD)']);
        }
    }
    foreach (['judul'=>150,'penulis'=>100,'nama'=>100,'email'=>100] as $f=>$limit) {
        if (in_array($f, $fields[$resource], true) && mb_strlen($d[$f], 'UTF-8') > $limit) {
            sendResponse(400, ['error'=>"$f terlalu panjang"]);
        }
    }
}
function jalankan(string $resource, string $model): void {
    authApiKey();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET','POST','PUT','DELETE'], true)) {
        header('Allow: GET, POST, PUT, DELETE');
        sendResponse(405, ['error'=>'Method tidak diizinkan']);
    }
    if (isset($_GET['id']) && !idValid($_GET['id'])) {
        sendResponse(400, ['error'=>'ID harus angka positif']);
    }
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    try {
        $db = (new Database)->connect();
        $m = new $model($db);
        if (isset($_GET['anggota_id'])) {
            if ($resource !== 'peminjaman' || $method !== 'GET' || $id !== null || !idValid($_GET['anggota_id'])) {
                sendResponse(400, ['error'=>'Parameter anggota_id tidak valid']);
            }
            $aid = (int)$_GET['anggota_id'];
            if (!(new Resource($db, 'anggota'))->cari($aid)) {
                sendResponse(404, ['error'=>'Anggota tidak ditemukan']);
            }
            sendResponse(200, $m->riwayat($aid));
        }
        switch ($method) {
            case 'GET':
                if ($id === null) sendResponse(200, $m->semua());
                $row = $m->cari($id);
                if ($row) sendResponse(200, $row);
                sendResponse(404, ['error'=>'Data tidak ditemukan']);
                break;
            case 'POST':
            case 'PUT':
                if ($method === 'PUT' && (!$id || !$m->cari($id))) {
                    sendResponse(404, ['error'=>'Data tidak ditemukan']);
                }
                if ($method === 'POST' && $id !== null) sendResponse(400, ['error'=>'POST tidak memerlukan id']);
                $body = json_decode(file_get_contents('php://input'), true);
                if (!is_array($body) || json_last_error() !== JSON_ERROR_NONE) {
                    sendResponse(400, ['error'=>'Body JSON tidak valid']);
                }
                validasi($resource, $body, $db);
                if ($method === 'POST') sendResponse(201, ['id'=>$m->tambah($body), 'pesan'=>'Data dibuat']);
                $m->ubah($id, $body);
                sendResponse(200, ['pesan'=>'Data diubah']);
                break;
            case 'DELETE':
                if (!$id || !$m->cari($id)) sendResponse(404, ['error'=>'Data tidak ditemukan']);
                $m->hapus($id);
                sendResponse(200, ['pesan'=>'Data dihapus']);
                break;
        }
    } catch (PDOException $e) {
        if (($e->errorInfo[0] ?? '') === '23000') {
            sendResponse(409, ['error'=>'Data terkait dengan data lain atau melanggar relasi']);
        }
        error_log($e->getMessage());
        sendResponse(500, ['error'=>'Kesalahan server']);
    }
}

