<?php $daftar = $db->getAllArtikel(); ?>
<h2>Daftar Artikel</h2>
<p><a class="tombol" href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<table>
<tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
<?php foreach ($daftar as $i => $a): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($a["judul"]) ?></td>
    <td><?= e($a["kategori"]) ?></td>
    <td><?= e(ucfirst($a["status"])) ?></td>
    <td><?= e(str_replace(",", ", ", $a["tag"])) ?></td>
    <td class="aksi">
        <a href="<?= e(url("artikel/ubah?id=" . $a["id"])) ?>">Ubah</a>
        <?= tombolHapus("artikel/hapus", $a["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$daftar): ?><tr><td colspan="6">Belum ada artikel.</td></tr><?php endif; ?>
</table>
