<?php
// Hapus hanya boleh lewat POST dengan token CSRF
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    redirect("artikel/index", "Permintaan hapus tidak valid.", "gagal");
}
$db->deleteArtikel((int)post("id"))
    ? redirect("artikel/index", "Artikel berhasil dihapus.")
    : redirect("artikel/index", "Artikel tidak ditemukan.", "gagal");
