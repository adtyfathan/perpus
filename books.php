<?php
// books.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// VULNERABILITY: SQL Injection in sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

$query = "SELECT * FROM books ORDER BY $sort $order";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - BookVault</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h1 {
            color: #333;
            font-size: 2em;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }

        .filters-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filters-bar label {
            color: #666;
            font-weight: 600;
        }

        .filters-bar select {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .book-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }

        .book-id {
            font-size: 0.9em;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .book-title {
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .book-body {
            padding: 20px;
        }

        .book-info {
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #666;
        }

        .info-row i {
            color: #667eea;
            width: 20px;
        }

        .book-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .action-btn {
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #1976d2;
        }

        .btn-edit:hover {
            background: #1976d2;
            color: white;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        .btn-delete:hover {
            background: #c62828;
            color: white;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            margin-top: 10px;
        }

        .badge-new {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-old {
            background: #fff3e0;
            color: #f57c00;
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

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .books-grid {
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
            <li><a href="books.php" class="active"><i class="fas fa-book"></i><span>Kelola Buku</span></a></li>
            <li><a href="search.php"><i class="fas fa-search"></i><span>Pencarian</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i><span>Pengaturan</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="page-header">
            <div>
                <h1><i class="fas fa-book"></i> Kelola Buku</h1>
                <p style="color: #666; margin-top: 5px;">Manajemen koleksi buku perpustakaan</p>
            </div>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button class="btn btn-primary" onclick="window.location.href='dashboard.php'">
                    <i class="fas fa-plus"></i> Tambah Buku
                </button>
            </div>
        </div>

        <div class="filters-bar">
            <label><i class="fas fa-sort"></i> Urutkan:</label>
            <select onchange="sortBooks(this.value)">
                <option value="id-DESC" <?php echo ($sort == 'id' && $order == 'DESC') ? 'selected' : ''; ?>>Terbaru
                </option>
                <option value="id-ASC" <?php echo ($sort == 'id' && $order == 'ASC') ? 'selected' : ''; ?>>Terlama</option>
                <option value="title-ASC" <?php echo ($sort == 'title' && $order == 'ASC') ? 'selected' : ''; ?>>Judul (A-Z)
                </option>
                <option value="title-DESC" <?php echo ($sort == 'title' && $order == 'DESC') ? 'selected' : ''; ?>>Judul
                    (Z-A)</option>
                <option value="author-ASC" <?php echo ($sort == 'author' && $order == 'ASC') ? 'selected' : ''; ?>>Penulis
                    (A-Z)</option>
                <option value="year-DESC" <?php echo ($sort == 'year' && $order == 'DESC') ? 'selected' : ''; ?>>Tahun
                    (Baru-Lama)</option>
            </select>
        </div>

        <div class="books-grid">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($book = mysqli_fetch_assoc($result)) {
                    $isNew = $book['year'] >= 2023;
                    ?>
                    <div class="book-card">
                        <div class="book-header">
                            <div class="book-id">#<?php echo $book['id']; ?></div>
                            <!-- VULNERABILITY: Stored XSS -->
                            <div class="book-title"><?php echo $book['title']; ?></div>
                        </div>
                        <div class="book-body">
                            <div class="book-info">
                                <div class="info-row">
                                    <i class="fas fa-user-edit"></i>
                                    <!-- VULNERABILITY: Stored XSS -->
                                    <span><?php echo $book['author']; ?></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo $book['year']; ?></span>
                                </div>
                                <span class="badge <?php echo $isNew ? 'badge-new' : 'badge-old'; ?>">
                                    <i class="fas fa-<?php echo $isNew ? 'star' : 'clock'; ?>"></i>
                                    <?php echo $isNew ? 'Buku Baru' : 'Koleksi Lama'; ?>
                                </span>
                            </div>
                            <div class="book-actions">
                                <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="action-btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <!-- VULNERABILITY: CSRF -->
                                <a href="delete_book.php?id=<?php echo $book['id']; ?>" class="action-btn btn-delete"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div style="grid-column: 1/-1; text-align: center; padding: 60px;">
                        <i class="fas fa-inbox" style="font-size: 5em; color: #ddd; margin-bottom: 20px;"></i>
                        <h3 style="color: #666;">Belum ada buku</h3>
                      </div>';
            }
            ?>
        </div>
    </div>

    <script>
        function sortBooks(value) {
            const [sort, order] = value.split('-');
            window.location.href = `books.php?sort=${sort}&order=${order}`;
        }
    </script>
</body>

</html>