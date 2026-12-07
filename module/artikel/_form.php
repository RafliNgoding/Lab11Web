<?php
/**
 * Helper form + validasi untuk modul artikel.
 * Diawali underscore dan tidak terdaftar di whitelist, jadi bukan route.
 */
function artikelOpsi(): array
{
    return [
        "kategori" => ["Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Berita" => "Berita", "Opini" => "Opini"],
        "status"   => ["draft" => "Draft", "publish" => "Publish"],
        "tag"      => ["php" => "PHP", "mysql" => "MySQL", "oop" => "OOP", "web" => "Web"],
    ];
}

function buildArtikelForm(string $action, string $submit, array $values = [], array $errors = []): Form
{
    $o = artikelOpsi();
    $form = new Form($action, $submit);
    $form->addHidden("csrf_token", getCsrfToken())
         ->addField("judul", "Judul", "text", [], ["required" => true])
         ->addField("kategori", "Kategori", "select", $o["kategori"], ["required" => true])
         ->addField("status", "Status", "radio", $o["status"], ["required" => true, "default" => "draft"])
         ->addField("tag", "Tag", "checkbox", $o["tag"])
         ->addField("isi", "Isi", "textarea", [], ["required" => true])
         ->setValues($values)
         ->setErrors($errors)
         ->setCancel(url("artikel/index"));
    return $form;
}

/** @return array [data bersih untuk database, daftar error] */
function validateArtikel(array $post): array
{
    $o = artikelOpsi();
    $errors = [];

    $judul = trim((string)($post["judul"] ?? ""));
    if ($judul === "") {
        $errors["judul"] = "Judul wajib diisi.";
    } elseif (mb_strlen($judul) > 150) {
        $errors["judul"] = "Judul maksimal 150 karakter.";
    }

    $kategori = (string)($post["kategori"] ?? "");
    if (!array_key_exists($kategori, $o["kategori"])) {
        $errors["kategori"] = "Pilih kategori yang tersedia.";
    }

    $status = (string)($post["status"] ?? "");
    if (!array_key_exists($status, $o["status"])) {
        $errors["status"] = "Pilih status artikel.";
    }

    $tagInput = $post["tag"] ?? [];
    $tagInput = is_array($tagInput) ? $tagInput : [];
    $tag = [];
    foreach ($tagInput as $t) {
        if (is_string($t) && array_key_exists($t, $o["tag"])) {
            $tag[] = $t;
        }
    }

    $isi = trim((string)($post["isi"] ?? ""));
    if ($isi === "") {
        $errors["isi"] = "Isi artikel wajib diisi.";
    }

    return [[
        "judul" => $judul, "kategori" => $kategori, "status" => $status,
        "tag" => implode(",", array_unique($tag)), "isi" => $isi,
    ], $errors];
}
