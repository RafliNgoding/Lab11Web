<?php
require_once __DIR__ . "/_form.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    setFlashMessage("error", "ID artikel tidak valid.");
    redirect("artikel/index");
}

$db = new Database();
$artikel = $db->getOne("artikel", ["id" => $id]);
if (!$artikel) {
    setFlashMessage("error", "Artikel tidak ditemukan.");
    redirect("artikel/index");
}

$values = $artikel;
$values["tag"] = $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("artikel/index");
    }
    [$data, $errors] = validateArtikel($_POST);
    $values = $_POST;

    if (!$errors) {
        $db->update("artikel", $data, ["id" => $id]);
        setFlashMessage("success", "Artikel berhasil diperbarui.");
        redirect("artikel/index");
    }
}

$form = buildArtikelForm(url("artikel/ubah") . "?id=" . $id, "Update Artikel", $values, $errors);
?>
<section class="content">
    <h2>Ubah Artikel</h2>
    <?php $form->displayForm(); ?>
</section>
