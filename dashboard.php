<?php
// dashboard.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// VULNERABILITY: SQL Injection in search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchQuery = $search ? "WHERE title LIKE '%$search%' OR author LIKE '%$search%'" : '';

$query = "SELECT * FROM books $searchQuery ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Statistics
$totalBooks = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books"));
$totalUsers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$recentBooks = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books WHERE year >= 2023"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BookVault</title>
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
            border-bottom: 1px solid rgba(255,255,255,0.2);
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
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        .nav-menu i {
            width: 20px;
            text-align: center;
        }

        .user-info {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
        }

        .user-info h4 {
            margin-bottom: 5px;
        }

        .user-info small {
            opacity: 0.8;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar h1 {
            color: #333;
            font-size: 1.8em;
        }

        .search-box {
            display: flex;
            gap: 10px;
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
        }

        .search-box button {
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
        }

        .stat-icon.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stat-icon.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .stat-icon.orange { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }

        .stat-info h3 {
            font-size: 2em;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #999;
            font-size: 0.9em;
        }

        .content-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h2 {
            color: #333;
            font-size: 1.5em;
        }

        .btn-primary {
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .books-table {
            width: 100%;
            border-collapse: collapse;
        }

        .books-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            color: #333;
            font-weight: 600;
            border-bottom: 2px solid #e0e0e0;
        }

        .books-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }

        .books-table tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .badge.new { background: #e3f2fd; color: #1976d2; }
        .badge.old { background: #fff3e0; color: #f57c00; }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9em;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #1976d2;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        .btn-edit:hover { background: #1976d2; color: white; }
        .btn-delete:hover { background: #c62828; color: white; }

        .warning-banner {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            margin-bottom: 30px;
        }

        .modal-header h2 {
            color: #333;
            font-size: 1.8em;
        }

        .close {
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #999;
        }

        .close:hover { color: #333; }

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

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }
            
            .sidebar-header h2,
            .nav-menu span,
            .user-info {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .search-box {
                margin: 20px 0;
            }
            
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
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
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
            <li><a href="books.php"><i class="fas fa-book"></i><span>Kelola Buku</span></a></li>
            <li><a href="search.php"><i class="fas fa-search"></i><span>Pencarian</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i><span>Pengaturan</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>

        <div class="user-info">
            <h4><?php echo $_SESSION['user']; ?></h4>
            <small><i class="fas fa-circle" style="color: #4caf50; font-size: 0.6em;"></i> Online</small>
        </div>
    </div>

    <div class="main-content">
        <div class="warning-banner">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Security Lab Environment</strong> - This system contains intentional vulnerabilities (SQL Injection, XSS, CSRF) for educational purposes only.
            </div>
        </div>

        <div class="top-bar">
            <h1>Dashboard</h1>
            <form class="search-box" method="GET" action="">
                <input type="text" name="search" placeholder="Cari buku berdasarkan judul atau penulis..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Cari</button>
            </form>
            <button class="btn-primary" onclick="openModal()">
                <i class="fas fa-plus"></i> Tambah Buku
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalBooks; ?></h3>
                    <p>Total Buku</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Total Pengguna</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $recentBooks; ?></h3>
                    <p>Buku Terbaru (2023+)</p>
                </div>
            </div>
        </div>

        <div class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> Daftar Buku</h2>
            </div>

            <table class="books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $isNew = $row['year'] >= 2023;
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            
                            // VULNERABILITY: Stored XSS - Data ditampilkan tanpa sanitasi
                            echo "<td>" . $row['title'] . "</td>"; 
                            echo "<td>" . $row['author'] . "</td>";
                            echo "<td>" . $row['year'] . "</td>";
                            echo "<td><span class='badge " . ($isNew ? "new" : "old") . "'>" . ($isNew ? "Baru" : "Lama") . "</span></td>";
                            
                            // VULNERABILITY: CSRF - Link GET untuk aksi delete
                            echo "<td>
                                    <a href='edit_book.php?id=" . $row['id'] . "' class='action-btn btn-edit'><i class='fas fa-edit'></i> Edit</a>
                                    <a href='delete_book.php?id=" . $row['id'] . "' class='action-btn btn-delete' onclick='return confirm(\"Yakin ingin menghapus buku ini?\")'><i class='fas fa-trash'></i> Hapus</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 40px;'>
                                <i class='fas fa-inbox' style='font-size: 3em; color: #ddd; display: block; margin-bottom: 10px;'></i>
                                Tidak ada buku ditemukan
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Buku -->
    <div id="addBookModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle"></i> Tambah Buku Baru</h2>
            </div>
            
            <!-- VULNERABILITY: Form vulnerable to CSRF & Stored XSS -->
            <form method="POST" action="add_book.php">
                <div class="form-group">
                    <label for="title"><i class="fas fa-book"></i> Judul Buku</label>
                    <input type="text" id="title" name="title" placeholder="Masukkan judul buku" required>
                </div>

                <div class="form-group">
                    <label for="author"><i class="fas fa-user-edit"></i> Penulis</label>
                    <input type="text" id="author" name="author" placeholder="Masukkan nama penulis" required>
                </div>

                <div class="form-group">
                    <label for="year"><i class="fas fa-calendar-alt"></i> Tahun Terbit</label>
                    <input type="text" id="year" name="year" placeholder="Contoh: 2024" required>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-save"></i> Simpan Buku
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('addBookModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addBookModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('addBookModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>