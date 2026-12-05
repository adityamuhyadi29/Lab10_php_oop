<?php

// Memanggil class Database dan Form
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// Memulai session
session_start();

// Mengambil alamat halaman
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

// Memisahkan URL menjadi beberapa bagian
$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan module dan page
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar routing halaman
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php"
];

// Menentukan route yang dipilih
$routeKey = $module . "/" . $page;

// Memanggil template header
include __DIR__ . "/template/header.php";

// Memeriksa apakah halaman tersedia
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";

}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>