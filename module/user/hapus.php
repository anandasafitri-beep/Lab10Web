<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    redirect("user/index", "Permintaan hapus tidak valid.", "gagal");
}
$db->deleteUser((int)post("id"))
    ? redirect("user/index", "User berhasil dihapus.")
    : redirect("user/index", "User tidak ditemukan.", "gagal");
