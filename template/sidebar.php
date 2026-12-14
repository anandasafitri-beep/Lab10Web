<nav>
<?php if (Auth::check()): ?>
<strong>Akun</strong>
<span>Halo, <?= e(Auth::user()["nama"]) ?></span>
<a href="<?= e(url("dashboard/index")) ?>">Dashboard</a>
<a href="<?= e(url("profil/index")) ?>">Profil</a>
<?php if (Auth::hasRole("admin")): ?>
<a href="<?= e(url("admin/kelola")) ?>">Kelola Pengguna</a>
<?php endif; ?>
<form method="post" action="<?= e(url("auth/logout")) ?>" class="inline">
    <input type="hidden" name="csrf" value="<?= e($_SESSION["csrf"]) ?>">
    <button type="submit">Logout</button>
</form>
<?php else: ?>
<strong>Akun</strong>
<a href="<?= e(url("auth/login")) ?>">Login</a>
<a href="<?= e(url("auth/register")) ?>">Registrasi</a>
<?php endif; ?>

<strong>Artikel</strong>
<a href="<?= e(url("artikel/index")) ?>">Daftar Artikel</a>
<a href="<?= e(url("artikel/api-demo")) ?>">Demo API (Fetch)</a>
<?php if (Auth::check()): ?><a href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a><?php endif; ?>
<strong>Kategori</strong>
<a href="<?= e(url("kategori/index")) ?>">Daftar Kategori</a>
<?php if (Auth::check()): ?><a href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a>
<strong>Pengguna</strong>
<a href="<?= e(url("user/index")) ?>">Daftar User</a>
<a href="<?= e(url("user/tambah")) ?>">Tambah User</a>
<?php endif; ?>
</nav>
