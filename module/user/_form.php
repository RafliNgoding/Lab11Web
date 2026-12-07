<?php
const USER_ROLES = ["user" => "User", "admin" => "Admin"];

/** $isEdit = true -> password opsional (kosong = tidak diganti). */
function buildUserForm(string $action, string $submit, array $values = [], array $errors = [], bool $isEdit = false, bool $lockRole = false): Form
{
    $form = new Form($action, $submit);
    $form->addHidden("csrf_token", getCsrfToken())
         ->addField("nama", "Nama Lengkap", "text", [], ["required" => true])
         ->addField("email", "Email", "email", [], ["required" => true])
         ->addField("password", $isEdit ? "Password baru (kosongkan jika tidak diganti)" : "Password (min. 8 karakter)",
                    "password", [], ["required" => !$isEdit]);
    if (!$lockRole) {
        $form->addField("role", "Role", "select", USER_ROLES, ["required" => true, "default" => "user"]);
    }
    $form->setValues($values)
         ->setErrors($errors)
         ->setCancel(url("user/index"));
    return $form;
}

/** @return array [data bersih, daftar error]. Role hanya diterima jika ada di daftar USER_ROLES. */
function validateUser(array $post, bool $isEdit = false, bool $lockRole = false): array
{
    $errors = [];
    $nama = trim((string)($post["nama"] ?? ""));
    $email = strtolower(trim((string)($post["email"] ?? "")));
    $password = (string)($post["password"] ?? "");
    $role = (string)($post["role"] ?? "user");

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!validasiEmail($email)) {
        $errors["email"] = "Email harus berformat valid.";
    }
    if (!$isEdit || $password !== "") {
        if (strlen($password) < 8) {
            $errors["password"] = "Password minimal 8 karakter.";
        } elseif (strlen($password) > 72) {
            $errors["password"] = "Password maksimal 72 karakter.";
        }
    }
    if (!$lockRole && !array_key_exists($role, USER_ROLES)) {
        $errors["role"] = "Role tidak valid.";
    }

    $data = ["nama" => $nama, "email" => $email];
    if (!$lockRole) {
        $data["role"] = $role;
    }
    if ($password !== "") {
        $data["password_hash"] = password_hash($password, PASSWORD_DEFAULT);
    }
    return [$data, $errors];
}
