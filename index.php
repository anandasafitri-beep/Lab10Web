<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/functions.php";

// Pengaturan cookie session (harus sebelum session_start)
ini_set("session.use_strict_mode", "1");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
// contoh: /lab10_php_oop/
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/");

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route
$routes = [];
foreach (["artikel", "kategori", "user"] as $m) {
    foreach (["index", "tambah", "ubah", "hapus"] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}
// Route Praktikum 11
$routes["auth/register"]   = __DIR__ . "/module/auth/register.php";
$routes["auth/login"]      = __DIR__ . "/module/auth/login.php";
$routes["auth/logout"]     = __DIR__ . "/module/auth/logout.php";
$routes["dashboard/index"] = __DIR__ . "/module/dashboard/index.php";
$routes["profil/index"]    = __DIR__ . "/module/profil/index.php";
$routes["admin/kelola"]    = __DIR__ . "/module/admin/kelola.php";
// Route Praktikum 12 (halaman pemanggil API; endpoint JSON ada di api/artikel.php)
$routes["artikel/api-demo"] = __DIR__ . "/module/artikel/api-demo.php";

// Route yang wajib login (daftar artikel & kategori tetap publik)
$protectedRoutes = [
    "dashboard/index", "profil/index",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
    "user/index", "user/tambah", "user/ubah", "user/hapus"
];
// Route yang wajib role tertentu
$roleRoutes = [
    "admin/kelola" => "admin"
];

$routeKey = $module . "/" . $page;
$routeValid = isset($routes[$routeKey]) && count($segments) <= 2;

// Pemeriksaan akses di sisi server, sebelum modul dijalankan
if ($routeValid) {
    if (isset($roleRoutes[$routeKey])) {
        Auth::requireRole($roleRoutes[$routeKey]);   // 302 ke login / 403
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();                        // 302 ke login
    }
}

// Konten modul ditampung dulu (output buffer) agar modul masih bisa
// melakukan redirect / mengubah status HTTP sebelum template dikirim.
ob_start();
if ($routeValid) {
    try {
        $db = new Database();
        require $routes[$routeKey];
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo "<h2>Terjadi kesalahan</h2><p>Permintaan tidak dapat diproses.</p>";
    }
} else {
    tampil404();
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
