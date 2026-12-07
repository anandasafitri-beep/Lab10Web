<?php
if (Auth::check()) {
    redirect("dashboard/index", "Anda sudah login.");
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = post("email");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    if (!csrfValid()) {
        $errors["email"] = "Sesi form tidak valid, silakan kirim ulang.";
    } else {
        $user = $db->findUserByEmail($email);
        $hash = $user["password_hash"] ?? null;

        // Akun tanpa hash (dibuat lewat CRUD user lama) tidak boleh login.
        // Hash dummy menjaga waktu proses tetap mirip saat email tidak ditemukan.
        $hashDipakai = $hash ?: '$2y$10$VS2VZj6d.uaCuhTLBEUNIeVsrEmaGeFZyn/7JjFIAggRTCqyBD0.a';
        $cocok = password_verify($password, $hashDipakai) && $hash;

        if ($user && $cocok) {
            session_regenerate_id(true);               // cegah session fixation
            $_SESSION["user"] = [                      // tanpa password / hash
                "id"    => (int)$user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            redirect("dashboard/index", "Login berhasil. Selamat datang, " . $user["nama"] . ".");
        }
        $errors["email"] = "Email atau password tidak sesuai.";   // pesan umum
    }
}

$form = new Form(url("auth/login"), "Login");
$form->addHidden("csrf", $_SESSION["csrf"]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues(["email" => $email]);
    $form->setErrors($errors);
}
?>
<h2>Login</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("auth/register")) ?>">Belum punya akun? Registrasi</a></p>
