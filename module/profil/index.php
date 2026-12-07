<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<p>Data berikut dibaca dari session, bukan dari database.</p>
<table>
<tr><th>ID</th><td><?= (int)$user["id"] ?></td></tr>
<tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr>
<tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
<tr><th>Role</th><td><?= e($user["role"]) ?></td></tr>
</table>
