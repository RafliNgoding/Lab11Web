<?php
require_once __DIR__ . "/_form.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    setFlashMessage("error", "ID pengguna tidak valid.");
    redirect("user/index");
}

$db = new Database();
$user = $db->getOne("users", ["id" => $id]);
if (!$user) {
    setFlashMessage("error", "Data pengguna tidak ditemukan.");
    redirect("user/index");
}

// Admin tidak boleh mengubah role akunnya sendiri (cegah tidak ada admin tersisa).
$lockRole = ((int)$user["id"] === (int)Auth::user()["id"]);

$values = $user;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("user/index");
    }
    [$data, $errors] = validateUser($_POST, true, $lockRole);
    $values = $_POST;

    if (!$errors) {
        try {
            $db->update("users", $data, ["id" => $id]);
            setFlashMessage("success", "Data pengguna berhasil diperbarui.");
            redirect("user/index");
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors["email"] = "Email sudah dipakai pengguna lain.";
            } else {
                throw $e;
            }
        }
    }
}

$form = buildUserForm(url("user/ubah") . "?id=" . $id, "Update", $values, $errors, true, $lockRole);
?>
<section class="content">
    <h2>Edit Pengguna</h2>
    <?php $form->displayForm(); ?>
</section>
