<?php
class Database
{
    private mysqli $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan pastikan MySQL aktif.");
        }
    }

    public function getAllArticles(): array
    {
        $result = $this->conn->query(
            "SELECT id, judul, kategori, isi, tanggal_dibuat FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticle(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function insertArticle(string $judul, string $kategori, string $isi): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, isi) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $judul, $kategori, $isi);
        return $stmt->execute();
    }

    public function updateArticle(int $id, string $judul, string $kategori, string $isi): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("sssi", $judul, $kategori, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
