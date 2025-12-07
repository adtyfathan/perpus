<?php
// add_book.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    die("Akses ditolak");
}

// VULNERABILITY: Menggunakan $_REQUEST, bisa menerima POST atau GET (memudahkan CSRF)
$title = $_REQUEST['title'];
$author = $_REQUEST['author'];
$year = $_REQUEST['year'];

// Simpan ke database tanpa sanitasi (Memungkinkan Stored XSS)
$query = "INSERT INTO books (title, author, year) VALUES ('$title', '$author', '$year')";
mysqli_query($conn, $query);

header("Location: dashboard.php");
?>