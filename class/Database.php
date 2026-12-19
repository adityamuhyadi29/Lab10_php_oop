
<?php

class Database
{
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
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Membaca seluruh data user
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        if (!$result) {
            return false;
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan data user
    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ss", $nama, $email);

        $hasil = $stmt->execute();

        $stmt->close();

        return $hasil;
    }

    // Menghapus data user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        $hasil = $stmt->execute();

        $stmt->close();

        return $hasil;
    }

    // Menutup koneksi database
    public function close()
    {
        $this->conn->close();
    }
}

?>