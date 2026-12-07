<?php
/**
 * Class Database - mengelola koneksi dan operasi data (MySQLi).
 * Semua nilai dari luar dikirim lewat prepared statement. Nama tabel/kolom
 * (identifier) tidak bisa di-bind, sehingga divalidasi dengan regex sebelum dipakai.
 */
class Database
{
    protected mysqli $conn;

    public function __construct(?array $config = null)
    {
        // Konfigurasi dipisahkan di config.php agar class tidak berisi kredensial.
        $config ??= require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- Inti: prepared statement ---------- */

    /** Menjalankan SQL ber-placeholder (?) dan mengembalikan statement. */
    public function query($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $params = array_map(fn($p) => is_bool($p) ? (int)$p : $p, array_values($params));
            $types = "";
            foreach ($params as $p) {
                $types .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
            }
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    public function fetchAll($sql, array $params = [])
    {
        $stmt = $this->query($sql, $params);
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function fetchOne($sql, array $params = [])
    {
        $rows = $this->fetchAll($sql, $params);
        return $rows[0] ?? null;
    }

    /* ---------- Validasi identifier ---------- */

    private function ident($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function whereClause(array $where, array &$params)
    {
        $parts = [];
        foreach ($where as $col => $val) {
            $parts[] = $this->ident($col) . " = ?";
            $params[] = $val;
        }
        return implode(" AND ", $parts);
    }

    /* ---------- Operasi generik ---------- */

    /** SELECT * dari tabel dengan kondisi kesamaan (AND) dan urutan opsional "kolom [ASC|DESC]". */
    public function get($table, array $where = [], $orderBy = null)
    {
        $sql = "SELECT * FROM " . $this->ident($table);
        $params = [];
        if ($where) {
            $sql .= " WHERE " . $this->whereClause($where, $params);
        }
        if ($orderBy !== null) {
            if (!preg_match('/^([A-Za-z_][A-Za-z0-9_]*)(\s+(ASC|DESC))?$/i', $orderBy, $m)) {
                throw new InvalidArgumentException("Urutan tidak valid.");
            }
            $sql .= " ORDER BY " . $this->ident($m[1]) . (isset($m[3]) ? " " . strtoupper($m[3]) : "");
        }
        return $this->fetchAll($sql, $params);
    }

    public function getOne($table, array $where)
    {
        $rows = $this->get($table, $where);
        return $rows[0] ?? null;
    }

    public function insert($table, array $data)
    {
        if (!$data) {
            throw new InvalidArgumentException("Data insert kosong.");
        }
        $cols = array_map([$this, "ident"], array_keys($data));
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->ident($table) . " (" . implode(", ", $cols) . ") VALUES ($marks)";
        $stmt = $this->query($sql, array_values($data));
        $stmt->close();
        return true;
    }

    public function update($table, array $data, array $where)
    {
        if (!$data || !$where) {
            throw new InvalidArgumentException("Data dan kondisi update wajib diisi.");
        }
        $sets = [];
        $params = [];
        foreach ($data as $col => $val) {
            $sets[] = $this->ident($col) . " = ?";
            $params[] = $val;
        }
        $sql = "UPDATE " . $this->ident($table) . " SET " . implode(", ", $sets)
            . " WHERE " . $this->whereClause($where, $params);
        $stmt = $this->query($sql, $params);
        $stmt->close();
        return true;
    }

    public function delete($table, array $where)
    {
        if (!$where) {
            throw new InvalidArgumentException("Kondisi delete wajib diisi.");
        }
        $params = [];
        $sql = "DELETE FROM " . $this->ident($table) . " WHERE " . $this->whereClause($where, $params);
        $stmt = $this->query($sql, $params);
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected > 0;
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    /* ---------- Method khusus tabel users ---------- */

    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id DESC");
    }

    /** Praktikum 11: cari akun berdasarkan email (untuk login & cek email ganda). */
    public function findUserByEmail($email)
    {
        return $this->fetchOne(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1",
            [$email]
        );
    }

    /**
     * Praktikum 11: registrasi publik. Role SENGAJA dikunci "user" di sini,
     * jadi tidak ada cara memilih admin lewat form registrasi.
     */
    public function registerUser($nama, $email, $passwordHash)
    {
        return $this->insertUser($nama, $email, $passwordHash, "user");
    }

    /** Dipakai registrasi (role user) dan CRUD admin (role bebas, tapi hanya admin yang bisa memanggilnya). */
    public function insertUser($nama, $email, $passwordHash, $role = "user")
    {
        return $this->insert("users", [
            "nama" => $nama, "email" => $email,
            "password_hash" => $passwordHash, "role" => $role,
        ]);
    }

    public function deleteUser($id)
    {
        return $this->delete("users", ["id" => (int)$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}
