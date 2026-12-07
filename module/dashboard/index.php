<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>
<p>
    <a class="tombol" href="<?= e(url("profil/index")) ?>">Profil Saya</a>
    <?php if (Auth::hasRole("admin")): ?>
        <a class="tombol" href="<?= e(url("admin/kelola")) ?>">Kelola Pengguna (Admin)</a>
    <?php endif; ?>
</p>
