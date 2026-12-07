<?php
// Sudah login? Tidak perlu daftar lagi.
if (Auth::check()) {
    redirect("dashboard/index");
}

$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("auth/register");
    }

    // 1) Ambil input
    $nama       = trim((string)($_POST["nama"] ?? ""));
    $email      = strtolower(trim((string)($_POST["email"] ?? "")));
    $password   = (string)($_POST["password"] ?? "");
    $konfirmasi = (string)($_POST["konfirmasi"] ?? "");
    $values = ["nama" => $nama, "email" => $email]; // password tidak pernah dikembalikan ke form

    // 2) Validasi di server (atribut required/minlength di HTML mudah dilewati)
    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!validasiEmail($email)) {
        $errors["email"] = "Email harus berformat valid.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    } elseif (strlen($password) > 72) {
        $errors["password"] = "Password maksimal 72 karakter."; // batas bcrypt
    }
    if ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    }

    // 3) Simpan
    if (!$errors) {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT); // satu arah, ada salt otomatis
                $db->registerUser($nama, $email, $hash);            // role dikunci "user" di Database
                setFlashMessage("success", "Registrasi berhasil. Silakan login.");
                redirect("auth/login");
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // dua orang daftar bersamaan -> UNIQUE index menolak
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors["nama"] = "Terjadi kesalahan pada proses registrasi.";
            }
        }
    }
}

$form = new Form(url("auth/register"), "Daftar");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("nama", "Nama", "text", [], ["required" => true])
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("password", "Password (min. 8 karakter)", "password", [], ["required" => true])
     ->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true])
     ->setValues($values)
     ->setErrors($errors);
?>
<section class="content">
    <h2>Registrasi Pengguna</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
</section>
