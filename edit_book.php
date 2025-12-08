<?php
// edit_book.php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// VULNERABILITY: SQL Injection
$query = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    // VULNERABILITY: SQL Injection & XSS
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];

    $updateQuery = "UPDATE books SET title = '$title', author = '$author', year = '$year' WHERE id = $id";
    mysqli_query($conn, $updateQuery);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - BookVault</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .edit-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 600px;
        }

        .edit-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .edit-header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .edit-header p {
            color: #666;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95em;
        }

        .form-group label i {
            color: #667eea;
            margin-right: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .warning-box i {
            color: #ffc107;
            margin-right: 10px;
        }

        .book-preview {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .book-preview h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .book-preview p {
            color: #666;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <div class="edit-container">
        <div class="edit-header">
            <h1><i class="fas fa-edit"></i> Edit Buku</h1>
            <p>Perbarui informasi buku yang sudah ada</p>
        </div>

        <div class="warning-box">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Perhatian:</strong> Perubahan akan langsung tersimpan di database
        </div>

        <div class="book-preview">
            <h3>Data Saat Ini:</h3>
            <p><strong>ID:</strong> <?php echo $book['id']; ?></p>
            <p><strong>Judul:</strong> <?php echo htmlspecialchars($book['title']); ?></p>
            <p><strong>Penulis:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
            <p><strong>Tahun:</strong> <?php echo htmlspecialchars($book['year']); ?></p>
        </div>

        <!-- VULNERABILITY: CSRF & SQL Injection -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="title">
                    <i class="fas fa-book"></i> Judul Buku
                </label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="author">
                    <i class="fas fa-user-edit"></i> Penulis
                </label>
                <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="year">
                    <i class="fas fa-calendar-alt"></i> Tahun Terbit
                </label>
                <input type="text" id="year" name="year" value="<?php echo htmlspecialchars($book['year']); ?>"
                    required>
            </div>

            <div class="button-group">
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" name="update" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>

</html>