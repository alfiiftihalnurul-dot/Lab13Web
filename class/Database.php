
<?php

class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "db_lab12_artikel";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            throw new Exception("Koneksi gagal: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function getAllArtikel()
    {
        $sql = "SELECT * FROM artikel ORDER BY id_artikel DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertArtikel($judul, $isi, $id_user)
    {
        $sql = "INSERT INTO artikel (judul, isi, id_user)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $judul, $isi, $id_user);

        return $stmt->execute();
    }
}
