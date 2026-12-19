
<?php

// Menyiapkan pesan
$pesan = "";

// Memeriksa apakah form dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        // Membuat objek database
        $db = new Database();

        // Mencari pengguna berdasarkan email
        $user = $db->findUserByEmail($email);

        // Memeriksa email dan password
        if ($user && password_verify($password, $user["password_hash"])) {

            // Memperbarui session ID untuk keamanan
            session_regenerate_id(true);

            // Menyimpan data pengguna ke session
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];

            // Mengarahkan pengguna ke dashboard
            header("Location: /Lab10Web/dashboard/index");
            exit;

        } else {

            // Menampilkan pesan jika login gagal
            $pesan = "Email atau password tidak sesuai.";
        }

        // Menutup koneksi database
        $db->close();

    } catch (Throwable $e) {

        // Mencatat kesalahan ke log
        error_log($e->getMessage());

        $pesan = "Terjadi kesalahan saat login.";
    }
}

?>

<!-- Halaman Login -->
<h2>Login</h2>

<!-- Menampilkan pesan -->
<p>
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<!-- Form Login -->
<form method="post">

    <label>Email</label>
    <input
        type="email"
        name="email"
        required
    >

    <label>Password</label>
    <input
        type="password"
        name="password"
        required
    >

    <button type="submit">Login</button>

</form>

<!-- Link menuju halaman registrasi -->
<p>
    <a href="/Lab10Web/auth/register">
        Belum punya akun? Registrasi
    </a>
</p>
