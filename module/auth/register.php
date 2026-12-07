<?php
// Registrasi publik. Role TIDAK diambil dari form: registerUser() selalu menyimpan 'user'.
if (Auth::check()) {
    redirect("dashboard/index", "Anda sudah login.");
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = post("nama");
    $email      = post("email");
    $password   = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $konfirmasi = is_string($_POST["konfirmasi"] ?? null) ? $_POST["konfirmasi"] : "";

    if (!csrfValid()) {
        $errors["nama"] = "Sesi form tidak valid, silakan kirim ulang.";
    } elseif ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errors["email"] = "Email harus valid.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    } elseif (strlen($password) > 72) {
        // batas efektif bcrypt (PASSWORD_DEFAULT) adalah 72 byte
        $errors["password"] = "Password maksimal 72 karakter.";
    } elseif ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    }

    if (!$errors) {
        if ($db->findUserByEmail($email)) {
            $errors["email"] = "Email sudah terdaftar.";
        } else {
            try {
                $db->registerUser($nama, $email, password_hash($password, PASSWORD_DEFAULT));
                redirect("auth/login", "Registrasi berhasil. Silakan login.");
            } catch (mysqli_sql_exception $ex) {
                if ($ex->getCode() !== 1062) throw $ex;   // email ganda (balapan request)
                $errors["email"] = "Email sudah terdaftar.";
            }
        }
    }
}

$form = new Form(url("auth/register"), "Daftar");
$form->addHidden("csrf", $_SESSION["csrf"]);
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues(["nama" => $nama, "email" => $email]);   // password tidak diisi ulang
    $form->setErrors($errors);
}
?>
<h2>Registrasi Pengguna</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("auth/login")) ?>">Sudah punya akun? Login</a></p>
