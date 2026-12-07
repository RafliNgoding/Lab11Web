<?php
$hasil = "";
$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        $errors["nama"] = "Token keamanan tidak valid, muat ulang halaman.";
    } else {
        if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
        if (!validasiEmail($email)) $errors["email"] = "Email harus berformat valid.";
        if ($pesan === "") $errors["pesan"] = "Pesan wajib diisi.";
    }

    if (!$errors) {
        $hasil = '<div class="alert-success">Terima kasih ' . e($nama) . ', pesan berhasil divalidasi.</div>';
        $values = [];
    }
}

$form = new Form(url("kontak/index"), "Kirim Pesan");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("nama", "Nama", "text", [], ["required" => true])
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("pesan", "Pesan", "textarea", [], ["required" => true])
     ->setValues($values)
     ->setErrors($errors);
?>
<section class="content">
    <h2>Hubungi Kami</h2>
    <?= $hasil ?>
    <?php $form->displayForm(); ?>
</section>
