<?php
$host = "localhost"; // atau IP server
$username = "root"; // username MySQL
$password = ""; // password MySQL
$dbname = "ruangnadin"; // nama database

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

