<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/functions.php";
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

$routeKey = $module . "/" . $page;

// Konten modul ditampung dulu (output buffer) agar modul masih bisa
// melakukan redirect / mengubah status HTTP sebelum template dikirim.
ob_start();
if (isset($routes[$routeKey]) && count($segments) <= 2) {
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
