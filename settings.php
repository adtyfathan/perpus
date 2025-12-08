<?php
// settings.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$message = '';

// VULNERABILITY: CSRF & SQL Injection in settings update
if (isset($_POST['save_settings'])) {
    $theme = $_POST['theme'];
    $notifications = isset($_POST['notifications']) ? 1 : 0;
    $username = $_SESSION['user'];

    // Simulate saving settings (dalam praktik nyata, Anda akan menyimpan ke database)
    $message = "Pengaturan berhasil disimpan!";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - BookVault</title>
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

        .page-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #666;
        }

        .settings-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
        }

        .settings-menu {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }

        .settings-menu-item {
            padding: 15px;
            margin-bottom: 5px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #666;
        }

        .settings-menu-item:hover,
        .settings-menu-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .settings-menu-item i {
            width: 20px;
        }

        .settings-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .settings-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
        }

        .settings-section:last-child {
            border-bottom: none;
        }

        .settings-section h2 {
            color: #333;
            font-size: 1.5em;
            margin-bottom: 20px;
        }

        .setting-item {
            margin-bottom: 25px;
        }

        .setting-item label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .setting-item p {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .setting-item select,
        .setting-item input[type="text"],
        .setting-item input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 30px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        input:checked+.slider:before {
            transform: translateX(30px);
        }

        .btn-save {
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1em;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .danger-zone {
            background: #ffebee;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #c62828;
        }

        .danger-zone h3 {
            color: #c62828;
            margin-bottom: 10px;
        }

        .btn-danger {
            background: #c62828;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 15px;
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

            .settings-container {
                grid-template-columns: 1fr;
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
            <li><a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cog"></i><span>Pengaturan</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-cog"></i> Pengaturan</h1>
            <p>Kelola preferensi dan konfigurasi sistem Anda</p>
        </div>

        <div class="settings-container">
            <div class="settings-menu">
                <div class="settings-menu-item active">
                    <i class="fas fa-palette"></i>
                    <span>Tampilan</span>
                </div>
                <div class="settings-menu-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                </div>
                <div class="settings-menu-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Keamanan</span>
                </div>
                <div class="settings-menu-item">
                    <i class="fas fa-database"></i>
                    <span>Database</span>
                </div>
            </div>

            <div class="settings-content">
                <?php if ($message): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $message; ?></span>
                    </div>
                <?php endif; ?>

                <!-- VULNERABILITY: CSRF in form -->
                <form method="POST" action="">
                    <div class="settings-section">
                        <h2><i class="fas fa-palette"></i> Pengaturan Tampilan</h2>

                        <div class="setting-item">
                            <label>Tema</label>
                            <p>Pilih tema yang Anda sukai untuk antarmuka</p>
                            <select name="theme">
                                <option value="light">Light Mode</option>
                                <option value="dark">Dark Mode</option>
                                <option value="auto">Otomatis (Sesuai Sistem)</option>
                            </select>
                        </div>

                        <div class="setting-item">
                            <label>Bahasa</label>
                            <p>Pilih bahasa untuk antarmuka aplikasi</p>
                            <select name="language">
                                <option value="id">Bahasa Indonesia</option>
                                <option value="en">English</option>
                            </select>
                        </div>
                    </div>

                    <div class="settings-section">
                        <h2><i class="fas fa-bell"></i> Notifikasi</h2>

                        <div class="setting-item"
                            style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <label>Notifikasi Email</label>
                                <p>Terima notifikasi melalui email</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notifications" checked>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="setting-item"
                            style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <label>Notifikasi Browser</label>
                                <p>Tampilkan notifikasi di browser</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="browser_notif">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="settings-section">
                        <h2><i class="fas fa-shield-alt"></i> Keamanan</h2>

                        <div class="setting-item">
                            <label>Two-Factor Authentication (2FA)</label>
                            <p>Aktifkan autentikasi dua faktor untuk keamanan ekstra</p>
                            <button type="button" class="btn-save" style="background: #e0e0e0; color: #666;">
                                <i class="fas fa-lock"></i> Aktifkan 2FA
                            </button>
                        </div>

                        <div class="setting-item">
                            <label>Session Timeout</label>
                            <p>Waktu sebelum otomatis logout (dalam menit)</p>
                            <select name="session_timeout">
                                <option value="15">15 Menit</option>
                                <option value="30" selected>30 Menit</option>
                                <option value="60">60 Menit</option>
                                <option value="120">2 Jam</option>
                            </select>
                        </div>
                    </div>

                    <div class="settings-section">
                        <h2><i class="fas fa-database"></i> Database & Backup</h2>

                        <div class="setting-item">
                            <label>Auto Backup</label>
                            <p>Backup otomatis database secara berkala</p>
                            <select name="auto_backup">
                                <option value="daily">Setiap Hari</option>
                                <option value="weekly" selected>Setiap Minggu</option>
                                <option value="monthly">Setiap Bulan</option>
                            </select>
                        </div>

                        <div class="setting-item">
                            <button type="button" class="btn-save" style="background: #4caf50;">
                                <i class="fas fa-download"></i> Backup Sekarang
                            </button>
                        </div>

                        <div class="danger-zone">
                            <h3><i class="fas fa-exclamation-triangle"></i> Danger Zone</h3>
                            <p style="color: #666; margin-bottom: 10px;">Tindakan ini bersifat permanen dan tidak dapat
                                dibatalkan</p>
                            <button type="button" class="btn-danger"
                                onclick="alert('Fitur ini dinonaktifkan untuk keamanan lab')">
                                <i class="fas fa-trash"></i> Reset Database
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="save_settings" class="btn-save">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>