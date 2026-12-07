<?php
if (Auth::check()) {
    redirect("dashboard/index");
}

$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("auth/login");
    }

    $email    = strtolower(trim((string)($_POST["email"] ?? "")));
    $password = (string)($_POST["password"] ?? "");

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        // Kalau email tidak ada, tetap jalankan password_verify() pada hash palsu
        // supaya waktu respons sama dan penyerang tidak bisa menebak email terdaftar.
        $hash = $user["password_hash"] ?? '$2y$10$SO8AfHNBb9W/DWD2FS6dCuHlyflgEqO2u/5ck1r0X83th/N1/AjGO';

        if (password_verify($password, $hash) && $user) {
            Auth::login($user); // regenerate session ID + simpan id/nama/email/role
            setFlashMessage("success", "Login berhasil. Selamat datang, " . $user["nama"] . "!");
            redirect("dashboard/index");
        }
        // Pesan, tidak membocorkan apakah emailnya terdaftar atau tidak.
        $errors["password"] = "Email atau password tidak sesuai.";
    } catch (RuntimeException | mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $errors["password"] = "Terjadi kesalahan saat login.";
    }
    $values["email"] = $email;
}

$form = new Form(url("auth/login"), "Masuk");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("password", "Password", "password", [], ["required" => true])
     ->setValues($values)
     ->setErrors($errors);
?>
<section class="content">
    <h2>Login</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
</section>
