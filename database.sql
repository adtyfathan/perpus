-- database.sql
CREATE DATABASE IF NOT EXISTS lab_perpus;
USE lab_perpus;

-- Tabel Users (Untuk Login SQL Injection)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50) -- Disimpan plain text untuk kemudahan lab
);

-- Tabel Books (Untuk Stored XSS)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    author VARCHAR(100),
    year VARCHAR(10)
);

-- Dummy Data
INSERT INTO users (username, password) VALUES ('admin', 'rahasia123');
INSERT INTO users (username, password) VALUES ('pustakawan', 'buku2024');

INSERT INTO books (title, author, year) VALUES ('Belajar PHP Dasar', 'Budi Santoso', '2023');
INSERT INTO books (title, author, year) VALUES ('Keamanan Jaringan', 'Andi Wijaya', '2022');