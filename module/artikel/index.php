<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?>
<p><a class="tombol" href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<?php endif; ?>

<section id="list-app"
         data-api="<?= e(url("api/artikel-list.php")) ?>"
         data-base="<?= e(url("artikel/")) ?>"
         data-csrf="<?= e($_SESSION["csrf"]) ?>"
         data-login="<?= Auth::check() ? "1" : "0" ?>">
    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off" maxlength="200">
    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>
<script src="<?= e(url("assets/js/artikel-list.js")) ?>" defer></script>
