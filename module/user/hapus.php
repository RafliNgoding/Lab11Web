<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !verifyCsrfToken($_POST["csrf_token"] ?? null)) {
    setFlashMessage("error", "Permintaan penghapusan tidak sah.");
    redirect("user/index");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id && $id === (int)Auth::user()["id"]) {
    setFlashMessage("error", "Anda tidak dapat menghapus akun Anda sendiri.");
} elseif ($id) {
    $db = new Database();
    $ok = $db->deleteUser($id);
    setFlashMessage($ok ? "success" : "error", $ok ? "Data pengguna berhasil dihapus." : "Data pengguna tidak ditemukan.");
} else {
    setFlashMessage("error", "ID pengguna tidak valid.");
}
redirect("user/index");
