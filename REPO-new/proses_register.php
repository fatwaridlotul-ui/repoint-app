<?php
$conn = new mysqli("localhost", "root", "", "reponew");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Simpan ke tabel USERS (untuk login)
    $sql1 = "INSERT INTO users (email, password) VALUES ('$email', '$password')";
    
    if ($conn->query($sql1) === TRUE) {
        $last_id = $conn->insert_id; // Ambil ID yang baru saja dibuat

        // 2. Simpan ke tabel USER (untuk profil)
        $sql2 = "INSERT INTO user (id_login, username) VALUES ('$last_id', '$username')";
        $conn->query($sql2);

        echo "<script>alert('Pendaftaran Berhasil! Silakan Login'); window.location='login_utama.php';</script>";
    } else {
        echo "Error: Email mungkin sudah terdaftar.";
    }
}
?>