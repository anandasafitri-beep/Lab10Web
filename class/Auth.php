<?php
/**
 * Pemeriksaan status login dan role.
 * Mengasumsikan session_start() sudah dipanggil oleh index.php
 * dan konstanta BASE_URL sudah didefinisikan.
 */
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function hasRole($role)
    {
        return (self::user()["role"] ?? "") === $role;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $_SESSION["flash"] = [
                "pesan" => "Silakan login terlebih dahulu.",
                "tipe"  => "gagal"
            ];
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit(
                '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
                . '<title>403</title></head><body>'
                . '<h2>403 - Anda tidak memiliki hak akses.</h2>'
                . '<p><a href="' . htmlspecialchars(BASE_URL . "dashboard/index", ENT_QUOTES, "UTF-8")
                . '">Kembali ke dashboard</a></p></body></html>'
            );
        }
    }
}
