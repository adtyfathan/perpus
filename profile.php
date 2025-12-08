<?php
// profile.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['user'];

// VULNERABILITY: SQL Injection in user profile query
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Get user's book statistics
$statsQuery = "SELECT COUNT(*) as total FROM books";
$statsResult = mysqli_query($conn, $statsQuery);
$stats = mysqli_fetch_assoc($statsResult);

if (isset($_POST['update_profile'])) {
    // VULNERABILITY: SQL Injection & XSS in profile update
    $newPassword = $_POST['password'];
    $email = $_POST['email'];

    $updateQuery = "UPDATE users SET password = '$newPassword', email = '$email' WHERE username = '$username'";
    mysqli_query($conn, $updateQuery);

    $success = "Profile berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - BookVault</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
            overflow-y: auto;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-header i {
            font-size: 2em;
        }

        .sidebar-header h2 {
            font-size: 1.5em;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .nav-menu i {
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            color: #667eea;
        }

        .profile-info h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .profile-info p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card h2 {
            color: #333;
            font-size: 1.5em;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-primary {
            width: 100%;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-item {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-item i {
            font-size: 2em;
            color: #667eea;
        }

        .stat-info {
            text-align: right;
        }

        .stat-info h3 {
            font-size: 2em;
            color: #333;
        }

        .stat-info p {
            color: #666;
        }

        .activity-item {
            padding: 15px;
            border-left: 3px solid #667eea;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .activity-item h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .activity-item p {
            color: #666;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar-header h2,
            .nav-menu span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-book-open"></i>
            <h2>BookVault</h2>
        </div>

        <ul class="nav-menu">
            <li><a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
            <li><a href="books.php"><i class="fas fa-book"></i><span>Kelola Buku</span></a></li>
            <li><a href="search.php"><i class="fas fa-search"></i><span>Pencarian</span></a></li>
            <li><a href="profile.php" class="active"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i><span>Pengaturan</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-info">
                <h1><?php echo $user['username']; ?></h1>
                <p><i class="fas fa-shield-alt"></i> Administrator Account</p>
            </div>
        </div>

        <div class="content-grid">
            <div class="card">
                <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>

                <?php if (isset($success)): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>

                <!-- VULNERABILITY: CSRF & SQL Injection in form -->
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Username</label>
                        <input type="text" id="username" value="<?php echo $user['username']; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>"
                            placeholder="email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password Baru</label>
                        <input type="password" id="password" name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>

                    <button type="submit" name="update_profile" class="btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <div>
                <div class="card">
                    <h2><i class="fas fa-chart-line"></i> Statistik</h2>

                    <div class="stat-item">
                        <i class="fas fa-book"></i>
                        <div class="stat-info">
                            <h3><?php echo $stats['total']; ?></h3>
                            <p>Total Buku</p>
                        </div>
                    </div>

                    <div class="stat-item">
                        <i class="fas fa-calendar-check"></i>
                        <div class="stat-info">
                            <h3><?php echo date('d'); ?></h3>
                            <p>Hari Aktif</p>
                        </div>
                    </div>

                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <div class="stat-info">
                            <h3><?php echo date('H:i'); ?></h3>
                            <p>Waktu Login</p>
                        </div>
                    </div>
                </div>

                <div class="card" style="margin-top: 30px;">
                    <h2><i class="fas fa-history"></i> Aktivitas Terakhir</h2>

                    <div class="activity-item">
                        <h4>Login ke sistem</h4>
                        <p><i class="fas fa-clock"></i> Hari ini, <?php echo date('H:i'); ?></p>
                    </div>

                    <div class="activity-item">
                        <h4>Melihat dashboard</h4>
                        <p><i class="fas fa-clock"></i> Beberapa menit yang lalu</p>
                    </div>

                    <div class="activity-item">
                        <h4>Update profile</h4>
                        <p><i class="fas fa-clock"></i> 1 jam yang lalu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>