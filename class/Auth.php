<?php
/**
 * Class Auth - memusatkan urusan login, session, dan hak akses (Praktikum 11).
 * Mengasumsikan session_start() sudah dipanggil di index.php (paling awal).
 * Semua method static, jadi dipakai langsung: Auth::check(), Auth::user(), dst.
 */
class Auth
{
    /** Sudah login atau belum? */
    public static function check(): bool
    {
        return isset($_SESSION["user"]);
    }

    /** Data user yang login (id, nama, email, role) atau null. Tidak pernah berisi password. */
    public static function user(): ?array
    {
        return $_SESSION["user"] ?? null;
    }

    public static function hasRole(string $role): bool
    {
        return self::check() && ($_SESSION["user"]["role"] ?? "") === $role;
    }

    /** Dipanggil setelah password terverifikasi: buat session login. */
    public static function login(array $user): void
    {
        // ID session baru -> mencegah session fixation (penyerang tidak bisa memakai ID lama).
        session_regenerate_id(true);
        // Simpan SEBAGIAN data saja. Jangan simpan password / password_hash.
        $_SESSION["user"] = [
            "id"    => (int)$user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"],
        ];
    }

    /** Hapus seluruh data session + cookie session, lalu mulai session kosong baru (untuk flash message). */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $p = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        }
        session_destroy();
        session_start();
    }

    /** Wajib login; kalau belum, arahkan ke halaman login. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            setFlashMessage("error", "Silakan login terlebih dahulu untuk mengakses halaman tersebut.");
            redirect("auth/login");
        }
    }

    /** Wajib login DAN punya role tertentu; kalau tidak, tampilkan 403. */
    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            $activeModule = "";
            include __DIR__ . "/../template/header.php";
            include __DIR__ . "/../template/403.php";
            include __DIR__ . "/../template/footer.php";
            exit; // buffer output otomatis dikirim
        }
    }
}
