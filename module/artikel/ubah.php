<?php
$id = (int)($_GET["id"] ?? 0);
$lama = $db->getArtikel($id);
if (!$lama) {
    tampil404();
    return;
}
require __DIR__ . "/form.php";
