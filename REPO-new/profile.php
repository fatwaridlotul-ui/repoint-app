<?php
session_start();
// 1. Koneksi Database
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Proteksi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login_utama.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// 3. AMBIL DATA USER (PERBAIKAN: u.nomor diambil dari tabel users, bukan u.phone dari tabel user)
$query = $conn->query("SELECT acc.email, acc.nomor, u.username, u.alamat 
                       FROM users acc 
                       LEFT JOIN user u ON acc.id = u.id_login 
                       WHERE acc.id = '$id_user'");
$user_db = $query->fetch_assoc();

// 4. LOGIKA DATA
$display_username = !empty($user_db['username']) ? $user_db['username'] : 'User';
$display_email    = !empty($user_db['email'])    ? $user_db['email']    : '-';
$display_nomor    = !empty($user_db['nomor'])    ? $user_db['nomor']    : '-'; 
$display_alamat   = !empty($user_db['alamat'])   ? $user_db['alamat']   : '';

// 5. Hitung Saldo (Sama seperti kodemu)
$res_masuk = $conn->query("SELECT SUM(nominal) as total FROM setorsampah WHERE id_user = '$id_user' AND status = 'Selesai'");
$total_masuk = $res_masuk->fetch_assoc()['total'] ?? 0;

$res_keluar = $conn->query("SELECT SUM(nominal) as total FROM tarik_saldo WHERE id_user = '$id_user'");
$total_keluar = $res_keluar->fetch_assoc()['total'] ?? 0;

$saldo_saat_ini = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; }
        .profile-card, .uang-card, .info-card { border-radius: 15px; border: none; }
        .menu-link { text-decoration: none; color: inherit; }
        .menu-card { border-radius: 12px; transition: 0.3s; cursor: pointer; border: none; }
        .menu-card:hover { transform: scale(1.03); background-color: #f8f9fa; }
        .logout-btn { border-radius: 50px; }
        .btn-back { border-radius: 50px; padding: 6px 18px; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">👤 Akun Saya</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-back shadow-sm bg-white text-dark">
            ← Kembali
        </a>
    </div>

    <div class="card shadow-sm profile-card mb-4">
        <div class="card-body">
            <h5 class="fw-bold text-success">Username: <?= htmlspecialchars($display_username) ?></h5>
            <p class="mb-1">📧 Email: <?= htmlspecialchars($display_email) ?></p>
            <p class="mb-0">📱 Nomor: <?= htmlspecialchars($display_nomor) ?></p>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-6">
            <a href="edit_profile.php" class="menu-link">
                <div class="card menu-card text-center shadow-sm p-3">
                    <span style="font-size: 20px;">✏️</span><br>
                    <small class="fw-bold">Edit Profile</small>
                </div>
            </a>
        </div>
        <div class="col-6">
            <a href="#lokasi-peta" class="menu-link">
                <div class="card menu-card text-center shadow-sm p-3">
                    <span style="font-size: 20px;">📍</span><br>
                    <small class="fw-bold">Alamat</small>
                </div>
            </a>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-6">
            <div class="card uang-card shadow-sm text-center p-3 bg-success text-white">
                <small>Total Setoran</small>
                <h5 class="fw-bold mb-0">Rp <?= number_format($total_masuk, 0, ',', '.') ?></h5>
            </div>
        </div>
        <div class="col-6">
            <div class="card uang-card shadow-sm text-center p-3 bg-danger text-white">
                <small>Uang Keluar</small>
                <h5 class="fw-bold mb-0">Rp <?= number_format($total_keluar, 0, ',', '.') ?></h5>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3">📌 Info Tambahan</h5>
    <div class="card shadow-sm info-card mb-3 p-3 bg-white">
        <h6>💳 Saldo Saat Ini</h6>
        <h4 class="text-success fw-bold">Rp <?= number_format($saldo_saat_ini, 0, ',', '.') ?></h4>
    </div>

    <h5 id="lokasi-peta" class="fw-bold mb-3 mt-4 text-secondary">📍 Lokasi Penjemputan</h5>
    <div class="card shadow-sm info-card mb-3 overflow-hidden border-0">
        <?php if (!empty($display_alamat)): ?>
            <iframe 
                width="100%" 
                height="200" 
                style="border:0" 
                loading="lazy" 
                src="https://maps.google.com/maps?q=<?= urlencode($display_alamat) ?>&output=embed">
            </iframe>
            <div class="p-3 bg-white">
                <small class="text-muted d-block">Alamat Terdaftar:</small>
                <span class="fw-semibold"><?= htmlspecialchars($display_alamat) ?></span>
            </div>
        <?php else: ?>
            <div class="p-5 text-center bg-white">
                <p class="text-muted mb-3">Alamat belum diatur.</p>
                <a href="edit_profile.php" class="btn btn-sm btn-outline-success px-4 rounded-pill">Set Alamat Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5 mb-4">
        <a href="logout.php" class="btn btn-danger logout-btn px-5 shadow-sm" onclick="return confirm('Yakin ingin keluar?')">
            🚪 Logout
        </a>
    </div>

</div>

</body>
</html>