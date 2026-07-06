<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

// Pastikan tidak ada error koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// LOGIKA PROSES (Taruh paling atas agar tidak muncul teks aneh di layar)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nomor    = mysqli_real_escape_string($conn, $_POST['phone']);

    // 1. Cek email
    $cek_user = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($cek_user->num_rows > 0) {
        // --- LOGIN ---
        $user = $cek_user->fetch_assoc();
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            
            // Redirect sesuai role
            if ($user['role'] == 1) {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $pesan_error = "Password salah!";
        }
    } else {
        // --- DAFTAR OTOMATIS ---
        $insert = $conn->query("INSERT INTO users (email, password, nomor, role, saldo) VALUES ('$email', '$password', '$nomor', 0, 0)");
        if ($insert) {
            $new_id = $conn->insert_id;
            $conn->query("INSERT INTO user (id_login, username) VALUES ('$new_id', '$username')");
            
            $_SESSION['user_id'] = $new_id;
            $_SESSION['role']    = 0;
            header("Location: dashboard.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Daftar - RepoNew</title>
    <style>
        body {
            margin: 0; padding: 0; font-family: 'Arial', sans-serif;
            background-color: #cfe8b4; display: flex; justify-content: center;
            align-items: center; min-height: 100vh;
        }
        .login-container { width: 100%; max-width: 350px; text-align: center; padding: 20px; }
        .brand-logo { font-size: 40px; font-weight: bold; color: #1A5D1A; letter-spacing: 5px; margin-bottom: 5px; display: block; }
        h2 { margin-bottom: 20px; font-weight: bold; letter-spacing: 2px; }
        .card-login { background-color: #f8debd; padding: 25px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: left; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; font-size: 11px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; color: #5D4037; }
        .input-group input { width: 100%; padding: 12px; border: none; border-radius: 10px; background-color: #ffffff; box-sizing: border-box; outline: none; font-size: 14px; }
        .btn-login { width: 100%; padding: 12px; background-color: #1A5D1A; color: white; border: none; border-radius: 20px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn-login:hover { background-color: #144514; }
        .info-text { font-size: 11px; color: #555; text-align: center; margin-top: 15px; line-height: 1.4; }
    </style>
</head>
<body>
    <div class="login-container">
        <span class="brand-logo">R.E.P.O</span>
        <h2>MASUK / DAFTAR</h2>

        <div class="card-login">
            <?php if(isset($pesan_error)): ?>
                <div style="color: red; font-size: 12px; margin-bottom: 10px; text-align: center;">
                    <b><?= $pesan_error ?></b>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="username" placeholder="Masukkan nama anda" required>
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@gmail.com" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 5 karakter" required>
                </div>
                <div class="input-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" placeholder="08xxxxxxx" required>
                </div>
                <button type="submit" class="btn-login">LANJUTKAN</button>
                <p class="info-text">*Jika belum punya akun, sistem akan otomatis mendaftarkan Anda.</p>
            </form>
        </div>
    </div>
</body>
</html>