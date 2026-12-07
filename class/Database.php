<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- Users (sesuai modul) ----------
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Praktikum 11: kolom password_hash NOT NULL. Untuk data latihan Praktikum 10
    // (tanpa password) dipakai nilai "!" yang tidak akan pernah lolos password_verify().
    public function insertUser($nama, $email, $passwordHash = "!")
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nama, $email, $passwordHash);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- Kategori ----------
    public function getKategori()
    {
        $result = $this->conn->query("SELECT id, nama FROM kategori ORDER BY nama");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- Artikel ----------
    public function getArtikel()
    {
        $sql = "SELECT a.id, a.judul, a.status, a.tag, a.isi, a.created_at,
                       k.nama AS kategori
                FROM artikel a
                LEFT JOIN kategori k ON k.id = a.kategori_id
                ORDER BY a.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sisss", $judul, $kategoriId, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sisssi", $judul, $kategoriId, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- Autentikasi (Praktikum 11) ----------
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
