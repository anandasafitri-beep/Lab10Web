<?php
/**
 * Praktikum 13: daftar artikel dengan pencarian + pagination (JSON).
 * GET api/artikel-list.php?q=kata&page=2
 * Publik, sama seperti halaman Daftar Artikel.
 */
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

try {
    $db = new Database();

    $keyword = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 10;
    $page    = ($page && $page > 0) ? $page : 1;

    $total      = $db->hitungArtikel($keyword);
    $totalPages = (int)ceil($total / $perPage);
    // halaman di luar rentang dikembalikan ke halaman terakhir
    $page       = min($page, max(1, $totalPages));
    $offset     = ($page - 1) * $perPage;

    echo json_encode([
        'success'    => true,
        'data'       => $db->cariArtikel($keyword, $perPage, $offset),
        'pagination' => [
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'total_pages'  => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
