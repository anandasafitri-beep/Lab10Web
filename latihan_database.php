<?php
require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$pesan = "";
$sukses = false;
$users = [];
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        try {
            if (($_POST["aksi"] ?? "") === "tambah") {
                $nama = trim((string)($_POST["nama"] ?? ""));
                $email = trim((string)($_POST["email"] ?? ""));
                if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $pesan = "Gagal: nama wajib diisi dan email harus valid.";
                } else {
                    $sukses = $db->insertUser($nama, $email);
                    $pesan = "Berhasil: data ditambahkan.";
                }
            } elseif (($_POST["aksi"] ?? "") === "hapus") {
                $sukses = $db->deleteUser((int)($_POST["id"] ?? 0));
                $pesan = $sukses ? "Berhasil: data dihapus." : "Gagal: data tidak ditemukan.";
            }
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $pesan = $ex->getCode() === 1062 ? "Gagal: email sudah terdaftar." : "Gagal memproses data.";
        }
    }
    $users = $db->getAllUsers();
} catch (RuntimeException $ex) {
    $pesan = $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Latihan 3: Class Database</h2>
<?php if ($pesan): ?><div class="pesan <?= $sukses ? "sukses" : "gagal" ?>"><?= e($pesan) ?></div><?php endif; ?>
<form method="post">
    <input type="hidden" name="aksi" value="tambah">
    <input type="text" name="nama" placeholder="Nama">
    <input type="text" name="email" placeholder="Email">
    <button type="submit">Tambah</button>
</form>
<table>
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($users as $u): ?>
<tr><td><?= e($u["id"]) ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td>
<td><form method="post"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= e($u["id"]) ?>"><button class="hapus">Hapus</button></form></td></tr>
<?php endforeach; ?>
</table>
</body>
</html>
