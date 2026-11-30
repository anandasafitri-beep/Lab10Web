<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function input($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ""; }

$hobi = array_filter((array)($_POST["hobi"] ?? []), "is_string");
$tanggal = input("tanggal_lahir");
$cek = DateTime::createFromFormat("Y-m-d", $tanggal);

$errors = [];
if (input("nama") === "") $errors[] = "Nama wajib diisi.";
if (!filter_var(input("email"), FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
if (input("pass") === "") $errors[] = "Password wajib diisi.";
if (!$cek || $cek->format("Y-m-d") !== $tanggal) $errors[] = "Tanggal lahir tidak valid.";
if (!in_array(input("jenis_kelamin"), ["L", "P"], true)) $errors[] = "Jenis kelamin wajib dipilih.";

$data = [
    "Nama Lengkap"   => input("nama"),
    "Email"          => input("email"),
    "Password"       => str_repeat("*", mb_strlen(input("pass"))),
    "Tanggal Lahir"  => $tanggal,
    "Jenis Kelamin"  => ["L" => "Laki-laki", "P" => "Perempuan"][input("jenis_kelamin")] ?? "-",
    "Agama"          => input("agama"),
    "Hobi"           => $hobi ? implode(", ", $hobi) : "-",
    "Alamat Lengkap" => input("alamat"),
];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil Form</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Data yang Diterima (POST)</h2>
<?php if ($errors): ?>
    <div class="pesan gagal"><?php foreach ($errors as $err) echo e($err) . "<br>"; ?></div>
<?php else: ?>
    <table>
    <?php foreach ($data as $label => $nilai): ?>
        <tr><th><?= e($label) ?></th><td><?= e($nilai) ?></td></tr>
    <?php endforeach; ?>
    </table>
<?php endif; ?>
<p><a href="form_input.php">Kembali ke form</a></p>
</body>
</html>
