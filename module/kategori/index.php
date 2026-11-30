<?php $daftar = $db->getAllKategori(); ?>
<h2>Daftar Kategori</h2>
<p><a class="tombol" href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a></p>
<table>
<tr><th>No</th><th>Nama Kategori</th><th>Jumlah Artikel</th><th>Aksi</th></tr>
<?php foreach ($daftar as $i => $k): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($k["nama"]) ?></td>
    <td><?= e($k["jumlah"]) ?></td>
    <td class="aksi">
        <a href="<?= e(url("kategori/ubah?id=" . $k["id"])) ?>">Ubah</a>
        <?= tombolHapus("kategori/hapus", $k["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$daftar): ?><tr><td colspan="4">Belum ada kategori.</td></tr><?php endif; ?>
</table>
