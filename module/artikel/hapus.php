<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !verifyCsrfToken($_POST["csrf_token"] ?? null)) {
    setFlashMessage("error", "Permintaan penghapusan tidak sah.");
    redirect("artikel/index");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id) {
    $db = new Database();
    $ok = $db->delete("artikel", ["id" => $id]);
    setFlashMessage($ok ? "success" : "error", $ok ? "Artikel berhasil dihapus." : "Artikel tidak ditemukan.");
} else {
    setFlashMessage("error", "ID artikel tidak valid.");
}
redirect("artikel/index");
