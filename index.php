<?php
// index.php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    // VULNERABILITY: Mengambil input mentah tanpa sanitasi
    $username = $_POST['username']; 
    $password = $_POST['password'];

    // VULNERABILITY: SQL Injection Point
    // Payload seperti: ' OR '1'='1 akan memanipulasi logika query
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    
    // Debugging: Tampilkan query agar terlihat di layar (Opsional, matikan di produksi)
    // echo "Debug Query: " . $query . "<br>";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Login Gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login Perpustakaan</title></head>
<body>
    <h2>Login Staff Perpustakaan</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username"><br><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br><br>
        <button type="submit" name="login">Masuk</button>
    </form>
</body>
</html>