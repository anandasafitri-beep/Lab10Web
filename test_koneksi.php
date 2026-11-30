<?php
require_once __DIR__ . '/class/Database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji Koneksi</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Uji Koneksi Database</h2>
<?php
try {
    $db = new Database();
    echo '<div class="pesan sukses">Koneksi database berhasil.</div>';
    $db->close();
} catch (RuntimeException $e) {
    echo '<div class="pesan gagal">' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
</body>
</html>
