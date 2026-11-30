<?php
require_once __DIR__ . '/class/Produk.php';

$laptop = new Produk("P001", "Laptop", 7500000, 5);
$mouse  = new Produk("P002", "Mouse", 85000, 20);

function tabel(Produk ...$daftar)
{
    echo "<table><tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th></tr>";
    foreach ($daftar as $p) {
        $p->tampilkanInfo();
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengayaan A - Produk</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Pengayaan A: Class Produk</h2>
<h3>Data awal</h3>
<?php tabel($laptop, $mouse); ?>

<?php
$laptop->ubahHarga(7000000);
$mouse->tambahStok(15);
$ditolak = !$mouse->ubahHarga(-1000);
?>
<h3>Setelah ubahHarga() dan tambahStok()</h3>
<?php tabel($laptop, $mouse); ?>
<p>Percobaan mengubah harga menjadi -1000: <strong><?= $ditolak ? "ditolak" : "diterima" ?></strong>.
Property bersifat private sehingga hanya dapat diubah melalui method.</p>
</body>
</html>
