<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    redirect("user/index", "Permintaan hapus tidak valid.", "gagal");
}
if ((int)post("id") === (int)Auth::user()["id"]) {
    redirect("user/index", "Anda tidak dapat menghapus akun yang sedang dipakai login.", "gagal");
}
$db->deleteUser((int)post("id"))
    ? redirect("user/index", "User berhasil dihapus.")
    : redirect("user/index", "User tidak ditemukan.", "gagal");
