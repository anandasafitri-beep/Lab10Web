<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    redirect("kategori/index", "Permintaan hapus tidak valid.", "gagal");
}
try {
    $ok = $db->deleteKategori((int)post("id"));
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1451) throw $ex; // 1451 = masih dipakai foreign key
    redirect("kategori/index", "Kategori tidak dapat dihapus karena masih dipakai artikel.", "gagal");
}
$ok ? redirect("kategori/index", "Kategori berhasil dihapus.")
    : redirect("kategori/index", "Kategori tidak ditemukan.", "gagal");
