<?php
$host = "localhost";
$users = 'admin';
$pass = 'admin123';
$dbname = 'book_catalog';

$conn = new mysqli($host, $users, $pass, $dbname);
if ($conn->connect_error) {
    die("koneksi gagal: " . $conn->connect_error);
}
?>
