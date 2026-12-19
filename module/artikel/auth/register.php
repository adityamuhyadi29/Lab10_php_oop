
<?php

// Menyiapkan pesan
$pesan = "";

// Memeriksa apakah form dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $nama        = trim($_POST["nama"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $password    = $_POST["password"] ?? "";
    $konfirmasi  = $_POST["konfirmasi"] ?? "";

    // Validasi nama dan email
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama dan email yang valid wajib diisi.";

    // Validasi panjang password
    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter.";

    // Validasi konfirmasi password
    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama.";

    } else {

        try {

            // Membuat objek database
            $db = new Database();

            // Memeriksa apakah email sudah terdaftar
            if ($db->findUserByEmail($email)) {

                $pesan = "Email sudah terdaftar.";

            } else {

                // Mengenkripsi password menggunakan password_hash
                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Menyimpan data pengguna ke database
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }

        } catch (Throwable $e) {

            // Mencatat error ke log
            error_log($e->getMessage());

            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

?>

<!-- Halaman Registrasi -->
<h2>Registrasi Pengguna</h2>

<!-- Menampilkan pesan -->
<p>
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<!-- Form Registrasi -->
<form method="post">

    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input
        type="password"
        name="password"
        minlength="8"
        required
    >

    <label>Konfirmasi Password</label>
    <input
        type="password"
        name="konfirmasi"
        minlength="8"
        required
    >

    <button type="submit">Daftar</button>

</form>

<!-- Link menuju halaman login -->
<p>
    <a href="/Lab10Web/auth/login">
        Sudah punya akun? Login
    </a>
</p>
