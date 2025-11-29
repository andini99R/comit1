-- Buat database--
CREATE DATABASE book_catalog;

-- Gunakan database
USE book_catalog;

-- Tabel untuk admin (users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL  
);

-- Tabel untuk katalog buku
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    description TEXT,
    cover_image VARCHAR(255)
);


INSERT INTO users (username, password) VALUES ('admin', 'admin123');