<?php
$server   = "localhost";
$username = "root";
$password = "";
$database = "login_registrasi"; // pastikan sama dengan nama database di phpMyAdmin

$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
