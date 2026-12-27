
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // MENAMPILKAN SEMUA ARTIKEL
    public function getAllArtikel()
    {
        $sql = "SELECT * FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // MENGAMBIL ARTIKEL BERDASARKAN ID
    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    // MENAMBAHKAN ARTIKEL
    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    // MENGUBAH ARTIKEL
    public function updateArtikel($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $judul, $isi, $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    // MENGHAPUS ARTIKEL
    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    
    // MENCARI USER BERDASARKAN EMAIL
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc() ?: null;

        $stmt->close();

        return $data;
    }

    // MENDAFTARKAN USER BARU
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    
    // MENUTUP KONEKSI DATABASE
    public function close()
    {
        $this->conn->close();
    }

    public function getConnection()
    {
    return $this->conn;
    }
}

?>
