<?php
// dashboard.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard Inventaris</title></head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['user']; ?></h1>
    <a href="logout.php">Logout</a>

    <h3>Tambah Buku Baru (Vulnerable Stored XSS & CSRF)</h3>
    <form method="POST" action="add_book.php">
        <input type="text" name="title" placeholder="Judul Buku" required>
        <input type="text" name="author" placeholder="Penulis" required>
        <input type="text" name="year" placeholder="Tahun" required>
        <button type="submit">Simpan Buku</button>
    </form>

    <hr>
    <h3>Daftar Buku</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul (Rentan XSS)</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Aksi (Rentan CSRF)</th>
        </tr>
        <?php
        $query = "SELECT * FROM books";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            
            // VULNERABILITY: Stored XSS
            // Data ditampilkan apa adanya. Jika attacker memasukkan script, script akan jalan.
            echo "<td>" . $row['title'] . "</td>"; 
            echo "<td>" . $row['author'] . "</td>";
            echo "<td>" . $row['year'] . "</td>";
            
            // VULNERABILITY: CSRF (Link GET request untuk aksi destruktif)
            echo "<td><a href='delete_book.php?id=" . $row['id'] . "'>Hapus</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>