<?php
require_once __DIR__ . '/class/Mahasiswa.php';

$daftar = [
    new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika"),
    new Mahasiswa("2024002", "Budi Santoso", "Sistem Informasi"),
    new Mahasiswa("2024003", "Citra Lestari", "Teknik Industri"),
];

function tabel(array $daftar)
{
    echo "<table><tr><th>NIM</th><th>Nama</th><th>Program Studi</th></tr>";
    foreach ($daftar as $mhs) {
        $mhs->tampilkanData();
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Latihan 1: Class dan Object</h2>
<h3>Data awal (3 object)</h3>
<?php tabel($daftar); ?>

<?php $daftar[1]->ubahProgramStudi("Teknik Informatika"); ?>
<h3>Setelah ubahProgramStudi() hanya pada object kedua</h3>
<?php tabel($daftar); ?>
<p>Hanya data Budi yang berubah. Ini membuktikan setiap object bersifat independen.</p>
</body>
</html>
