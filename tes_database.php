
<?php

require_once __DIR__ . '/class/Database.php';

try {

    // Membuat objek Database
    $db = new Database();

    echo "<h2>Pengujian Database</h2>";

    echo "<p>Koneksi database berhasil!</p>";

    // Menambahkan data user
    echo "<h3>Insert Data</h3>";

    $tambah = $db->insertUser(
        "Andi",
        "andi@gmail.com"
    );

    if ($tambah) {
        echo "Data berhasil ditambahkan!";
    } else {
        echo "Data gagal ditambahkan!";
    }

    // Membaca seluruh data user
    echo "<h3>Data Seluruh User</h3>";

    $users = $db->getAllUsers();

    if ($users !== false && count($users) > 0) {

        echo "<table border='1' cellpadding='8'>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Nama</th>";
        echo "<th>Email</th>";
        echo "</tr>";

        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["nama"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["email"]) . "</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "Belum ada data user atau terjadi kesalahan.";
    }

    // Menghapus data user dengan ID 1
    echo "<h3>Delete Data</h3>";

    $hapus = $db->deleteUser(1);

    if ($hapus && $db->query("SELECT ROW_COUNT()")->fetch_row()[0] > 0) {
        echo "Data berhasil dihapus!";
    } elseif ($hapus) {
        echo "Data tidak ditemukan!";
    } else {
        echo "Data gagal dihapus!";
    }

    $db->close();

} catch (RuntimeException $e) {

    echo $e->getMessage();

}

?>