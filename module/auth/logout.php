<?php
// Logout hanya lewat POST + token CSRF (mengubah state). GET hanya dialihkan.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect(Auth::check() ? "dashboard/index" : "auth/login", "Gunakan tombol Logout untuk keluar.", "gagal");
}
if (!csrfValid()) {
    redirect("dashboard/index", "Permintaan logout tidak valid.", "gagal");
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "", time() - 42000,
        $params["path"], $params["domain"], $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Mulai session baru yang bersih hanya untuk pesan flash
session_start();
redirect("auth/login", "Anda telah logout.");
