<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_siswa";

$connect = mysqli_connect($host, $username, $password, $database);

if (!$connect) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");
?>
