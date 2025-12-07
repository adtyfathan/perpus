<?php
// delete_book.php
session_start();
include 'db.php';

// VULNERABILITY: Tidak ada cek Token CSRF. 
// Attacker bisa mengirim link: delete_book.php?id=1 ke admin, dan buku terhapus.

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM books WHERE id = $id";
    mysqli_query($conn, $query);
}

header("Location: dashboard.php");
?>