<?php
require_once __DIR__ . "/_form.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("artikel/index");
    }
    [$data, $errors] = validateArtikel($_POST);
    $values = $_POST; // input tidak hilang ketika ada error

    if (!$errors) {
        $db = new Database();
        $db->insert("artikel", $data);
        setFlashMessage("success", "Artikel berhasil ditambahkan.");
        redirect("artikel/index");
    }
}

$form = buildArtikelForm(url("artikel/tambah"), "Simpan Artikel", $values, $errors);
?>
<section class="content">
    <h2>Tambah Artikel</h2>
    <?php $form->displayForm(); ?>
</section>
