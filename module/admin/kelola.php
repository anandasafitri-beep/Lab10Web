<?php
// Akses dibatasi di router (Auth::requireRole('admin') pada index.php).
$daftar = $db->getAllUsersWithRole();
?>
<h2>Kelola Pengguna (Admin)</h2>
<p>Role diubah lewat phpMyAdmin, bukan lewat form web.</p>
<table>
<tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr>
<?php foreach ($daftar as $i => $u): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($u["nama"]) ?></td>
    <td><?= e($u["email"]) ?></td>
    <td><?= e($u["role"]) ?></td>
</tr>
<?php endforeach; ?>
</table>
