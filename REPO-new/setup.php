<?php
// 1. Koneksi ke MySQL server
$conn = new mysqli("localhost", "root", "");

// Cek koneksi
if($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Buat database
$sql_db = "CREATE DATABASE IF NOT EXISTS reponew";
$conn->query($sql_db);

// 3. Pilih database
$conn->select_db("reponew");

// 4. Buat tabel setorsampah
$sql_table = "CREATE TABLE IF NOT EXISTS setorsampah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_sampah VARCHAR(50),
    berat DECIMAL(5,2),
    nominal INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_table);

echo "Database & tabel siap!";
$conn->close();
?>