<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = post("nama");
    $email = post("email");
    if (!csrfValid()) $errors["nama"] = "Sesi form tidak valid, silakan kirim ulang.";
    elseif ($nama === "") $errors["nama"] = "Nama wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Nama maksimal 100 karakter.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $errors["email"] = "Email harus valid.";

    if (!$errors) {
        try {
            $id === null ? $db->insertUser($nama, $email) : $db->updateUser($id, $nama, $email);
            redirect("user/index", $id === null ? "User berhasil disimpan." : "User berhasil diubah.");
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $errors["email"] = "Email sudah terdaftar.";
        }
    }
}

$form = new Form(url($id === null ? "user/tambah" : "user/ubah?id=$id"), "Simpan");
$form->addHidden("csrf", $_SESSION["csrf"]);
$form->addField("nama", "Nama Lengkap", "text");
$form->addField("email", "Email", "text");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues($_POST);
    $form->setErrors($errors);
} elseif ($id !== null) {
    $form->setValues($lama);
}
?>
<h2><?= $id === null ? "Tambah" : "Ubah" ?> User</h2>
<?php $form->displayForm(); ?>
