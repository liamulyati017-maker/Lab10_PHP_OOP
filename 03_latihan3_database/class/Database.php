<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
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

    /** Hanya untuk SQL tetap, tanpa input pengguna. */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Prepared statement: nilai dikirim terpisah dari perintah SQL. */
    private function run($sql, $types = "", array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    private function all($sql, $types = "", array $params = [])
    {
        return $this->run($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function one($sql, $id)
    {
        return $this->all($sql, "i", [$id])[0] ?? null;
    }

    /* ---------- users ---------- */
    public function getAllUsers()
    {
        return $this->all("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function getUser($id)
    {
        return $this->one("SELECT id, nama, email FROM users WHERE id = ?", $id);
    }

    public function insertUser($nama, $email)
    {
        $this->run("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]);
        return true;
    }

    public function updateUser($id, $nama, $email)
    {
        $this->run("UPDATE users SET nama = ?, email = ? WHERE id = ?", "ssi", [$nama, $email, $id]);
        return true;
    }

    public function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
}
