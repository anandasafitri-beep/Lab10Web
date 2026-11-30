<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = post("nama");
    if (!csrfValid()) $errors["nama"] = "Sesi form tidak valid, silakan kirim ulang.";
    elseif ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Nama maksimal 100 karakter.";

    if (!$errors) {
        try {
            $id === null ? $db->insertKategori($nama) : $db->updateKategori($id, $nama);
            redirect("kategori/index", $id === null ? "Kategori berhasil disimpan." : "Kategori berhasil diubah.");
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $errors["nama"] = "Nama kategori sudah ada.";
        }
    }
}

$form = new Form(url($id === null ? "kategori/tambah" : "kategori/ubah?id=$id"), "Simpan");
$form->addHidden("csrf", $_SESSION["csrf"]);
$form->addField("nama", "Nama Kategori", "text");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues($_POST);
    $form->setErrors($errors);
} elseif ($id !== null) {
    $form->setValues($lama);
}
?>
<h2><?= $id === null ? "Tambah" : "Ubah" ?> Kategori</h2>
<?php $form->displayForm(); ?>
