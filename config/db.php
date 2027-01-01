<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "pantai_gk";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>