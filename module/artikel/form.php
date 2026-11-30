<?php
// Dipakai bersama oleh tambah.php dan ubah.php ($id = null berarti tambah)
$kategori = ["" => "-- Pilih Kategori --"] + array_column($db->getAllKategori(), "nama", "id");
$statusList = ["draft" => "Draft", "terbit" => "Terbit"];
$tagList = ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Keamanan" => "Keamanan"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = post("judul");
    $kategoriId = post("kategori_id");
    $status = post("status");
    $tag = array_values(array_intersect(array_keys($tagList), array_filter((array)($_POST["tag"] ?? []), "is_string")));
    $isi = post("isi");

    // Validasi server-side
    if (!csrfValid()) $errors["judul"] = "Sesi form tidak valid, silakan kirim ulang.";
    elseif ($judul === "") $errors["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($judul) > 200) $errors["judul"] = "Judul maksimal 200 karakter.";
    if ($kategoriId === "" || !isset($kategori[$kategoriId])) $errors["kategori_id"] = "Kategori wajib dipilih.";
    if (!isset($statusList[$status])) $errors["status"] = "Status wajib dipilih.";
    if ($isi === "") $errors["isi"] = "Isi artikel wajib diisi.";

    if (!$errors) {
        $data = [$judul, (int)$kategoriId, $status, implode(",", $tag), $isi];
        if ($id === null) {
            $db->insertArtikel(...$data);
            redirect("artikel/index", "Artikel berhasil disimpan.");
        }
        $db->updateArtikel($id, ...$data);
        redirect("artikel/index", "Artikel berhasil diubah.");
    }
}

$form = new Form(url($id === null ? "artikel/tambah" : "artikel/ubah?id=$id"), "Simpan");
$form->addHidden("csrf", $_SESSION["csrf"]);
$form->addField("judul", "Judul", "text");
$form->addField("kategori_id", "Kategori", "select", $kategori);
$form->addField("status", "Status", "radio", $statusList, ["value" => "draft"]);
$form->addField("tag", "Tag", "checkbox", $tagList);
$form->addField("isi", "Isi", "textarea");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues($_POST);       // input tidak hilang saat terjadi kesalahan
    $form->setErrors($errors);
} elseif ($id !== null) {
    $lama["tag"] = $lama["tag"] === "" ? [] : explode(",", $lama["tag"]);
    $form->setValues($lama);
}
?>
<h2><?= $id === null ? "Tambah" : "Ubah" ?> Artikel</h2>
<?php if ($errors): ?><div class="pesan gagal">Data belum tersimpan. Periksa isian berikut.</div><?php endif; ?>
<?php $form->displayForm(); ?>
