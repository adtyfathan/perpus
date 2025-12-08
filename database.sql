-- database.sql
CREATE DATABASE IF NOT EXISTS lab_perpus;
USE lab_perpus;

-- Tabel Users (Untuk Login SQL Injection)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Books (Untuk Stored XSS)
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    year VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Comments (Untuk Reflected XSS & Stored XSS)
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Clear existing data (disable foreign key checks temporarily)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE comments;
TRUNCATE TABLE books;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- Dummy Users
INSERT INTO users (username, password, email) VALUES 
('admin', 'rahasia123', 'admin@bookvault.com'),
('pustakawan', 'buku2024', 'pustakawan@bookvault.com'),
('john_doe', 'password123', 'john@example.com');

-- Dummy Books
INSERT INTO books (title, author, year) VALUES 
('Belajar PHP Dasar', 'Budi Santoso', '2023'),
('Keamanan Jaringan', 'Andi Wijaya', '2022'),
('Pemrograman Web Modern', 'Siti Rahma', '2024'),
('Database Management System', 'Rudi Hermawan', '2023'),
('Cyber Security Fundamentals', 'Linda Kusuma', '2024'),
('Cloud Computing Essentials', 'Ahmad Fadli', '2023'),
('Machine Learning for Beginners', 'Dewi Lestari', '2024'),
('Mobile App Development', 'Yoga Pratama', '2022'),
('DevOps Best Practices', 'Rina Anggraini', '2023'),
('Ethical Hacking Guide', 'Bambang Sudrajat', '2024');

-- Dummy Comments (untuk testing XSS)
INSERT INTO comments (book_id, username, comment) VALUES
(1, 'admin', 'Buku yang sangat bagus untuk pemula!'),
(1, 'pustakawan', 'Recommended untuk yang baru belajar PHP'),
(2, 'john_doe', 'Materinya lengkap dan mudah dipahami'),
(3, 'admin', 'Tutorial yang sangat membantu');

-- Create index for better performance
CREATE INDEX idx_username ON users(username);
CREATE INDEX idx_book_title ON books(title);
CREATE INDEX idx_book_author ON books(author);