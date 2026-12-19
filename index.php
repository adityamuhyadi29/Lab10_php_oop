
<?php

// Memulai session
session_start();

// Memanggil class yang dibutuhkan
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mengambil alamat halaman dari URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

// Memisahkan URL menjadi module dan page
$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan module dan page
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Menggabungkan module dan page
$routeKey = $module . "/" . $page;

// Daftar routing halaman
$routes = [
    "artikel/index"     => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"    => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"      => __DIR__ . "/module/artikel/ubah.php",

    "auth/register"     => __DIR__ . "/module/auth/register.php",
    "auth/login"        => __DIR__ . "/module/auth/login.php",
    "auth/logout"       => __DIR__ . "/module/auth/logout.php",

    "dashboard/index"   => __DIR__ . "/module/dashboard/index.php"
];

// Daftar halaman yang membutuhkan login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah"
];

// Memeriksa autentikasi pengguna
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memanggil template header
include __DIR__ . "/template/header.php";

// Memeriksa apakah halaman tersedia
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    // Menampilkan halaman 404 jika route tidak ditemukan
    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>
