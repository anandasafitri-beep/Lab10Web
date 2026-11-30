<?php
// Fungsi bantu yang dipakai modul-modul
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function url($path)
{
    return BASE_URL . $path;
}

/** Mengambil input POST berupa string (aman bila dikirim sebagai array) */
function post($key)
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : "";
}

function redirect($path, $pesan, $tipe = "sukses")
{
    $_SESSION["flash"] = ["pesan" => $pesan, "tipe" => $tipe];
    header("Location: " . url($path));
    exit;
}

function csrfValid()
{
    return hash_equals($_SESSION["csrf"], post("csrf"));
}

function tampil404()
{
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

function tombolHapus($route, $id)
{
    return '<form method="post" action="' . e(url($route)) . '" class="inline" '
        . 'onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">'
        . '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">'
        . '<input type="hidden" name="id" value="' . (int)$id . '">'
        . '<button class="hapus">Hapus</button></form>';
}
