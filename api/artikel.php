<?php
/**
 * REST API artikel (Praktikum 12)
 *
 *   GET    api/artikel.php          daftar artikel          (publik)
 *   GET    api/artikel.php?id=5     satu artikel            (publik)
 *   POST   api/artikel.php          tambah artikel          (wajib login + CSRF)
 *   PUT    api/artikel.php?id=5     ganti seluruh artikel   (wajib login + CSRF)
 *   PATCH  api/artikel.php?id=5     ubah sebagian artikel   (wajib login + CSRF)
 *   DELETE api/artikel.php?id=5     hapus artikel           (wajib login + CSRF)
 *
 * Semua respons berupa JSON murni (tanpa template HTML, tanpa redirect).
 */
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const STATUS_VALID = ['draft', 'terbit'];
const METHOD_VALID = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

/** Mengirim respons JSON lalu menghentikan skrip */
function kirim(int $kode, array $isi): void
{
    http_response_code($kode);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

function gagal(int $kode, string $pesan): void
{
    kirim($kode, ['success' => false, 'message' => $pesan]);
}

/** Tag boleh berupa string "PHP,OOP" atau array ["PHP","OOP"] */
function rapikanTag($tag): string
{
    if (is_array($tag)) {
        $tag = implode(',', array_filter($tag, 'is_string'));
    }
    return is_string($tag) ? trim($tag) : '';
}

$method = $_SERVER['REQUEST_METHOD'];

// 1. Hanya method yang didukung
if (!in_array($method, METHOD_VALID, true)) {
    header('Allow: ' . implode(', ', METHOD_VALID));
    gagal(405, 'Method tidak diizinkan');
}

try {
    // 2. Operasi tulis: wajib login dan token CSRF (session sama dengan index.php)
    if ($method !== 'GET') {
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            gagal(401, 'Silakan login terlebih dahulu');
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            gagal(403, 'Token CSRF tidak valid');
        }
    }

    // 3. ID untuk GET satu data, PUT, PATCH, DELETE
    $id = null;
    if (isset($_GET['id']) || $method === 'PUT' || $method === 'PATCH' || $method === 'DELETE') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            gagal(400, 'ID tidak valid');
        }
    }

    // 4. Body JSON untuk POST, PUT, PATCH
    $input = [];
    if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            gagal(400, 'Body harus berupa JSON yang valid');
        }
    }

    $db = new Database();

    /* ---------------- GET ---------------- */
    if ($method === 'GET') {
        if ($id !== null) {
            $artikel = $db->getArtikelApiById($id);
            if (!$artikel) {
                gagal(404, 'Artikel tidak ditemukan');
            }
            kirim(200, ['success' => true, 'data' => $artikel]);
        }
        kirim(200, ['success' => true, 'data' => $db->getArtikelApi()]);
    }

    /* ---------------- DELETE ---------------- */
    if ($method === 'DELETE') {
        if (!$db->deleteArtikel($id)) {
            gagal(404, 'Artikel tidak ditemukan');
        }
        kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    /* ------- POST / PUT / PATCH: gabungkan data lama (jika ada) dengan input ------- */
    $lama = null;
    if ($id !== null) {
        $lama = $db->getArtikel($id);
        if (!$lama) {
            gagal(404, 'Artikel tidak ditemukan');
        }
    }
    // PATCH: field yang tidak dikirim memakai nilai lama. POST/PUT: harus lengkap.
    $pakaiLama = ($method === 'PATCH');
    $ambil = function (string $kunci, $bawaan = null) use ($input, $lama, $pakaiLama) {
        if (array_key_exists($kunci, $input)) {
            return $input[$kunci];
        }
        return $pakaiLama ? ($lama[$kunci] ?? $bawaan) : $bawaan;
    };

    $judul      = is_string($ambil('judul')) ? trim($ambil('judul')) : '';
    $isi        = is_string($ambil('isi')) ? trim($ambil('isi')) : '';
    $kategoriId = filter_var($ambil('kategori_id'), FILTER_VALIDATE_INT);
    $status     = $ambil('status', 'draft');
    $tag        = rapikanTag($ambil('tag', ''));

    // Validasi di server (validasi JavaScript hanya membantu pengguna)
    if ($judul === '' || $isi === '') {
        gagal(400, 'Judul dan isi wajib diisi');
    }
    if (mb_strlen($judul) > 200) {
        gagal(400, 'Judul maksimal 200 karakter');
    }
    if (mb_strlen($tag) > 200) {
        gagal(400, 'Tag maksimal 200 karakter');
    }
    if (!is_string($status) || !in_array($status, STATUS_VALID, true)) {
        gagal(400, 'Status harus draft atau terbit');
    }
    if (!$kategoriId || !$db->getKategori($kategoriId)) {
        gagal(400, 'Kategori tidak valid');
    }

    /* ---------------- POST ---------------- */
    if ($method === 'POST') {
        $idBaru = $db->createArtikel($judul, $kategoriId, $status, $tag, $isi);
        kirim(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => $idBaru
        ]);
    }

    /* ---------------- PUT / PATCH ---------------- */
    $db->updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi);
    kirim(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui', 'id' => $id]);
} catch (Throwable $e) {
    // Detail error hanya ke log server, tidak ke client
    error_log($e->getMessage());
    gagal(500, 'Terjadi kesalahan pada server');
}
