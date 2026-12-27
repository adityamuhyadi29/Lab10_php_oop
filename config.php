
<?php

$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];

// Memanggil class Database.
require_once __DIR__ . '/class/Database.php';

// Membuat objek database.
$db = new Database(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['db_name']
);

?>