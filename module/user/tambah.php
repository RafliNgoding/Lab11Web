<?php
require_once __DIR__ . "/_form.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("user/index");
    }
    [$data, $errors] = validateUser($_POST);
    $values = $_POST;

    if (!$errors) {
        try {
            $db = new Database();
            $db->insertUser($data["nama"], $data["email"], $data["password_hash"], $data["role"]);
            setFlashMessage("success", "Data pengguna berhasil ditambahkan.");
            redirect("user/index");
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // email sudah terdaftar (UNIQUE)
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                throw $e;
            }
        }
    }
}

$form = buildUserForm(url("user/tambah"), "Simpan", $values, $errors);
?>
<section class="content">
    <h2>Tambah Pengguna</h2>
    <?php $form->displayForm(); ?>
</section>
