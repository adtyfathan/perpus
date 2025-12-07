<?php
// db.php
$host = "localhost";
$user = "root";
$pass = "1234"; // Sesuaikan dengan password database Anda
$name = "lab_perpus";

$conn = mysqli_connect($host, $user, $pass, $name);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>