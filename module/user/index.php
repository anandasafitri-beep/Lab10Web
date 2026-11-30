<?php $daftar = $db->getAllUsers(); ?>
<h2>Daftar User</h2>
<p><a class="tombol" href="<?= e(url("user/tambah")) ?>">Tambah User</a></p>
<table>
<tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($daftar as $i => $u): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($u["nama"]) ?></td>
    <td><?= e($u["email"]) ?></td>
    <td class="aksi">
        <a href="<?= e(url("user/ubah?id=" . $u["id"])) ?>">Ubah</a>
        <?= tombolHapus("user/hapus", $u["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$daftar): ?><tr><td colspan="4">Belum ada user.</td></tr><?php endif; ?>
</table>
