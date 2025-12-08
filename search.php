<?php
// search.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$results = [];
$searchPerformed = false;

if (isset($_GET['q'])) {
    $search = $_GET['q'];
    $category = isset($_GET['category']) ? $_GET['category'] : 'all';

    // VULNERABILITY: SQL Injection in advanced search
    if ($category == 'all') {
        $query = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR year LIKE '%$search%'";
    } elseif ($category == 'title') {
        $query = "SELECT * FROM books WHERE title LIKE '%$search%'";
    } elseif ($category == 'author') {
        $query = "SELECT * FROM books WHERE author LIKE '%$search%'";
    } else {
        $query = "SELECT * FROM books WHERE year LIKE '%$search%'";
    }

    $result = mysqli_query($conn, $query);
    $searchPerformed = true;

    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian - BookVault</title>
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

        .search-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .search-hero h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        .search-hero p {
            font-size: 1.2em;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .advanced-search {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 800px;
            margin: 0 auto;
        }

        .search-input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-input-group input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1.1em;
        }

        .search-input-group button {
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1em;
        }

        .filter-options {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .results-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .results-header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .results-header h2 {
            color: #333;
            font-size: 1.5em;
        }

        .result-count {
            color: #999;
            margin-top: 5px;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .book-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .book-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .book-card h3 {
            color: #333;
            font-size: 1.3em;
            margin-bottom: 10px;
        }

        .book-meta {
            color: #666;
            margin-bottom: 15px;
        }

        .book-meta i {
            color: #667eea;
            margin-right: 5px;
        }

        .book-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-view {
            flex: 1;
            padding: 10px;
            background: #e3f2fd;
            color: #1976d2;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
        }

        .no-results i {
            font-size: 5em;
            color: #ddd;
            margin-bottom: 20px;
        }

        .no-results h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .no-results p {
            color: #999;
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
            <li><a href="search.php" class="active"><i class="fas fa-search"></i><span>Pencarian</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i><span>Pengaturan</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="search-hero">
            <h1><i class="fas fa-search"></i> Pencarian Advanced</h1>
            <p>Temukan buku yang Anda cari dengan mudah dan cepat</p>

            <div class="advanced-search">
                <form method="GET" action="">
                    <div class="search-input-group">
                        <input type="text" name="q" placeholder="Cari judul, penulis, atau tahun..."
                            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" required>
                        <button type="submit"><i class="fas fa-search"></i> Cari</button>
                    </div>

                    <div class="filter-options">
                        <label
                            class="filter-btn <?php echo (!isset($_GET['category']) || $_GET['category'] == 'all') ? 'active' : ''; ?>">
                            <input type="radio" name="category" value="all" <?php echo (!isset($_GET['category']) || $_GET['category'] == 'all') ? 'checked' : ''; ?> style="display: none;">
                            <i class="fas fa-th"></i> Semua
                        </label>
                        <label
                            class="filter-btn <?php echo (isset($_GET['category']) && $_GET['category'] == 'title') ? 'active' : ''; ?>">
                            <input type="radio" name="category" value="title" <?php echo (isset($_GET['category']) && $_GET['category'] == 'title') ? 'checked' : ''; ?> style="display: none;">
                            <i class="fas fa-book"></i> Judul
                        </label>
                        <label
                            class="filter-btn <?php echo (isset($_GET['category']) && $_GET['category'] == 'author') ? 'active' : ''; ?>">
                            <input type="radio" name="category" value="author" <?php echo (isset($_GET['category']) && $_GET['category'] == 'author') ? 'checked' : ''; ?> style="display: none;">
                            <i class="fas fa-user-edit"></i> Penulis
                        </label>
                        <label
                            class="filter-btn <?php echo (isset($_GET['category']) && $_GET['category'] == 'year') ? 'active' : ''; ?>">
                            <input type="radio" name="category" value="year" <?php echo (isset($_GET['category']) && $_GET['category'] == 'year') ? 'checked' : ''; ?> style="display: none;">
                            <i class="fas fa-calendar"></i> Tahun
                        </label>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($searchPerformed): ?>
            <div class="results-section">
                <div class="results-header">
                    <h2><i class="fas fa-list-ul"></i> Hasil Pencarian</h2>
                    <p class="result-count">Ditemukan <?php echo count($results); ?> buku</p>
                </div>

                <?php if (count($results) > 0): ?>
                    <div class="book-grid">
                        <?php foreach ($results as $book): ?>
                            <div class="book-card">
                                <!-- VULNERABILITY: Stored XSS -->
                                <h3><?php echo $book['title']; ?></h3>
                                <div class="book-meta">
                                    <p><i class="fas fa-user-edit"></i> <?php echo $book['author']; ?></p>
                                    <p><i class="fas fa-calendar-alt"></i> <?php echo $book['year']; ?></p>
                                </div>
                                <div class="book-actions">
                                    <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn-view">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <!-- VULNERABILITY: CSRF -->
                                    <a href="delete_book.php?id=<?php echo $book['id']; ?>" class="btn-view"
                                        style="background: #ffebee; color: #c62828;"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3>Tidak Ada Hasil</h3>
                        <p>Maaf, tidak ada buku yang cocok dengan pencarian Anda.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>

</html>