<?php
session_start();
// Koneksi database
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 1. CEK SESSION
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// --- BAGIAN OTOMATIS: MEMPERBAIKI DATABASE JIKA KOLOM PHONE BELUM ADA ---
$check_phone = $conn->query("SHOW COLUMNS FROM `user` LIKE 'phone'");
if ($check_phone->num_rows == 0) {
    $conn->query("ALTER TABLE `user` ADD `phone` VARCHAR(20) NULL AFTER `alamat` ");
}

// 2. QUERY AMBIL DATA
$sql = "SELECT acc.email, u.username, u.alamat, u.phone 
        FROM users acc 
        LEFT JOIN user u ON acc.id = u.id_login 
        WHERE acc.id = '$id_user'";

$query = $conn->query($sql);
$user = $query->fetch_assoc();

// 3. LOGIKA SIMPAN PERUBAHAN
if (isset($_POST['save'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);

    $cek = $conn->query("SELECT * FROM user WHERE id_login = '$id_user'");
    
    if ($cek->num_rows > 0) {
        $sql_update = "UPDATE user SET username = '$username', alamat = '$alamat', phone = '$phone' WHERE id_login = '$id_user'";
        $conn->query($sql_update);
    } else {
        $sql_insert = "INSERT INTO user (id_login, username, alamat, phone) VALUES ('$id_user', '$username', '$alamat', '$phone')";
        $conn->query($sql_insert);
    }

    // Setelah simpan, arahkan kembali ke dashboard agar data terbaru terlihat
    echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - RepoNew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7ec; }
        .edit-card { border-radius: 20px; border: none; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-save { background: linear-gradient(135deg, #198754, #2ecc71); border: none; border-radius: 10px; color: white; padding: 12px; font-weight: 600; }
        .btn-save:hover { background: #157347; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="card edit-card p-4">
        <h4 class="fw-bold mb-4 text-center">👤 Edit Profil</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Email (Hanya Baca)</label>
                <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Nomor HP</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required placeholder="Masukkan nomor HP aktif">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" name="save" class="btn btn-save">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn btn-light border text-muted rounded-3">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>