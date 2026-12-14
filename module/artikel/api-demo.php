<?php
// Halaman demo Praktikum 12: memanggil api/artikel.php dengan Fetch.
// Halaman publik; tombol simpan/hapus akan ditolak API (401) bila belum login.
$kategori = $db->getAllKategori();
?>
<h2>Daftar Artikel dari API</h2>
<div id="api-app"
     data-api="<?= e(url("api/artikel.php")) ?>"
     data-csrf="<?= e($_SESSION["csrf"]) ?>">

    <h3>Tambah Artikel (tanpa reload)</h3>
    <?php if (!Auth::check()): ?>
        <p class="pesan gagal">Anda belum login. Pengiriman data akan ditolak server (401).
            <a href="<?= e(url("auth/login")) ?>">Login</a></p>
    <?php endif; ?>
    <form id="form-artikel">
        <p><label for="judul">Judul</label><br>
            <input type="text" id="judul" size="50" required></p>
        <p><label for="kategori_id">Kategori</label><br>
            <select id="kategori_id" required>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int)$k["id"] ?>"><?= e($k["nama"]) ?></option>
                <?php endforeach; ?>
            </select></p>
        <p><label for="status">Status</label><br>
            <select id="status">
                <option value="draft">Draft</option>
                <option value="terbit">Terbit</option>
            </select></p>
        <p><label for="isi">Isi</label><br>
            <textarea id="isi" rows="4" cols="50" required></textarea></p>
        <button type="submit">Simpan Artikel</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>

    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>
</div>
<script src="<?= e(url("assets/js/artikel-api.js")) ?>" defer></script>
