<?php
/**
 * Kumpulan fungsi pembantu (dipindahkan dari Lab9Web).
 */

/** Escape output agar aman dari XSS. */
function e($nilai): string
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    if ($persen < 0 || $persen > 100) {
        return 0;
    }
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 100): string
{
    $bersih = trim(strip_tags($teks));
    if (mb_strlen($bersih) <= $batas) {
        return $bersih;
    }
    return mb_substr($bersih, 0, $batas) . '...';
}

/** Membentuk URL absolut-path dari path route, mis. url('artikel/tambah'). */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Redirect ke route lain. Output yang sudah ter-buffer dibuang. */
function redirect(string $path): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . url($path));
    exit;
}

/** Kompatibilitas Praktikum 10: sekarang cukup meneruskan ke Auth::check(). */
function isLoggedIn(): bool
{
    return Auth::check();
}

/* ---------- Flash message ---------- */
function setFlashMessage(string $tipe, string $pesan): void
{
    $_SESSION['flash_message'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function renderFlashMessage(): void
{
    if (!empty($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        $kelas = $flash['tipe'] === 'success' ? 'alert-success' : 'alert-error';
        echo '<div class="' . $kelas . '">' . e($flash['pesan']) . '</div>';
        unset($_SESSION['flash_message']);
    }
}

/* ---------- CSRF ---------- */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
