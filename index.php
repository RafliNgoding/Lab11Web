<?php
/**
 * Front controller + router (Praktikum 10, ditambah autentikasi Praktikum 11).
 * Semua request masuk lewat file ini (lihat .htaccess). Path dibaca dari PATH_INFO,
 * mis. /Lab10Web/04_tugas_integrasi_modular/artikel/tambah -> modul "artikel", halaman "tambah".
 */
ob_start(); // supaya redirect() tetap bisa mengirim header setelah template dimuat
session_start();

// Base URL dihitung otomatis dari lokasi index.php (mis. "/lab10_php_oop")
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/helpers/functions.php";

$path = $_SERVER["PATH_INFO"] ?? "/home/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module = $segments[0] ?? "home";
$page = $segments[1] ?? "index";

// Whitelist route: hanya route terdaftar yang boleh dimuat
$routes = [
    "home/index"    => __DIR__ . "/module/home/index.php",
    "profil/index"  => __DIR__ . "/module/profil/index.php",
    "kontak/index"  => __DIR__ . "/module/kontak/index.php",
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
    "user/index"    => __DIR__ . "/module/user/index.php",
    "user/tambah"   => __DIR__ . "/module/user/tambah.php",
    "user/ubah"     => __DIR__ . "/module/user/ubah.php",
    "user/hapus"    => __DIR__ . "/module/user/hapus.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login"    => __DIR__ . "/module/auth/login.php",
    "auth/logout"   => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/kelola"  => __DIR__ . "/module/admin/kelola.php",
];

// Route yang wajib login
$protectedRoutes = [
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "user/index", "dashboard/index",
];

// Route khusus role admin (otomatis ikut wajib login). Dicek di SERVER, bukan hanya disembunyikan di menu.
$adminRoutes = [
    "user/tambah", "user/ubah", "user/hapus",
    "admin/kelola",
];

$routeKey = $module . "/" . $page;
$found = count($segments) <= 2 && array_key_exists($routeKey, $routes);

if ($found) {
    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole("admin");      // belum login -> ke login; bukan admin -> 403
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();            // belum login -> ke login
    }
}

$activeModule = $found ? $module : "";
if (!$found) {
    http_response_code(404);
}

include __DIR__ . "/template/header.php";
if ($found) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo '<div class="alert-error">Terjadi kesalahan pada server. '
            . 'Periksa konfigurasi dan service database.</div>';
    }
} else {
    include __DIR__ . "/template/404.php";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
