<?php
session_start();
// Koneksi database
$conn = new mysqli("localhost", "root", "", "reponew");

// 1. CEK SESSION & ROLE (PENTING: Mencegah nama berubah jadi Petugas Repo)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] == 1) { 
    header("Location: login_utama.php"); 
    exit; 
}

$id_user_login = $_SESSION['user_id'];

// 2. QUERY AMBIL DATA
$res_user = $conn->query("SELECT u.email, u.saldo, p.username 
                          FROM users u 
                          LEFT JOIN user p ON u.id = p.id_login 
                          WHERE u.id = '$id_user_login'");

$user_data = $res_user->fetch_assoc();

if (!$user_data) {
    header("Location: logout.php");
    exit;
}

// --- LOGIKA NAMA USER ---
$raw_username = $user_data['username'] ?? '';
$email_user = $user_data['email'] ?? '';

if (empty($raw_username)) {
    $parts = explode('@', $email_user);
    $nama_tampil = $parts[0]; 
} else {
    $nama_tampil = $raw_username;
}

$saldo_resmi = $user_data['saldo'] ?? 0;

// 3. HITUNG PENDING
$cek_p = $conn->query("SELECT COUNT(*) as total FROM setorsampah WHERE id_user = '$id_user_login' AND status = 'Pending'");
$jumlah_pending = $cek_p->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RepoNew - Dashboard</title>
    <meta http-equiv="refresh" content="30">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7ec; }
        .header-box { background: linear-gradient(135deg, #198754, #2ecc71); color: white; border-radius: 0 0 30px 30px; padding: 40px 20px; }
        .saldo-card { background: white; border-radius: 15px; margin-top: -30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: none; }
        .menu-container { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; text-align: center; }
        .icon-menu { width: 45px; height: 45px; font-size: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 12px; background-color: rgba(25, 135, 84, 0.1); transition: 0.2s; }
        .icon-menu:active { transform: scale(0.9); background-color: rgba(25, 135, 84, 0.2); }
        .menu-link { text-decoration: none !important; color: #333 !important; }
        .menu-label { font-size: 9px; font-weight: 600; margin-top: 8px; display: block; }
        .trx-card { border: none; border-radius: 12px; margin-bottom: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .badge-pending { font-size: 0.7rem; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; border-radius: 20px; padding: 4px 10px; }
    </style>
</head>
<body>

<div class="header-box text-center">
    <h6 class="fw-bold mb-1">HALLO, <?= strtoupper(htmlspecialchars($nama_tampil)) ?> 👋</h6>
    <p class="small opacity-75 mb-0" style="font-size: 11px;">ID Member: #<?= $id_user_login ?></p>
</div>

<div class="container pb-5">
    <div class="card saldo-card p-4 text-center mb-4">
        <span class="text-muted small fw-bold text-uppercase" style="font-size: 10px;">Saldo Tabungan</span>
        <h2 class="fw-bold text-success mt-1">Rp <?= number_format($saldo_resmi, 0, ',', '.') ?></h2>
        
        <?php if ($jumlah_pending > 0): ?>
            <div class="mt-2">
                <span class="badge-pending"><i class="bi bi-hourglass-split"></i> <?= $jumlah_pending ?> Setoran Menunggu</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white p-3 rounded-4 shadow-sm mb-4">
        <div class="menu-container">
            <a href="setorsampah.php" class="menu-link">
                <div class="icon-menu">♻️</div>
                <span class="menu-label">Setor</span>
            </a>
            <a href="tarik_saldo.php" class="menu-link">
                <div class="icon-menu" style="background-color:rgba(220,53,69,0.1)">💸</div>
                <span class="menu-label">Tarik</span>
            </a>
            <a href="edukasi.php" class="menu-link">
                <div class="icon-menu" style="background-color:rgba(13,202,240,0.1)">📘</div>
                <span class="menu-label">Edukasi</span>
            </a>
            <a href="riwayat.php" class="menu-link">
                <div class="icon-menu" style="background-color:rgba(255,193,7,0.1)">📄</div>
                <span class="menu-label">Riwayat</span>
            </a>
            <a href="profile.php" class="menu-link">
                <div class="icon-menu" style="background-color:rgba(13, 110, 253, 0.1)">👤</div>
                <span class="menu-label">Profil</span>
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
        <h6 class="fw-bold mb-0">Riwayat Terakhir</h6>
        <a href="logout.php" class="btn btn-sm btn-outline-danger border-0 fw-bold" style="font-size: 11px;">Keluar</a>
    </div>

    <div id="trx-list">
        <?php
        $q_trx = $conn->query("(SELECT 'masuk' as tipe, kategori, nominal, tanggal FROM setorsampah WHERE id_user = '$id_user_login' AND status = 'Selesai')
                               UNION 
                               (SELECT 'keluar' as tipe, 'Tarik Saldo' as kategori, nominal, tanggal FROM tarik_saldo WHERE id_user = '$id_user_login')
                               ORDER BY tanggal DESC LIMIT 5");

        if ($q_trx && $q_trx->num_rows > 0):
            while($t = $q_trx->fetch_assoc()):
                $is_in = ($t['tipe'] == 'masuk');
        ?>
        <div class="card trx-card">
            <div class="card-body d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded-3 me-3 <?= $is_in ? 'bg-success text-success' : 'bg-danger text-danger' ?> bg-opacity-10">
                        <i class="bi <?= $is_in ? 'bi-plus-circle' : 'bi-dash-circle' ?>"></i>
                    </div>
                    <div>
                        <span class="d-block fw-bold" style="font-size: 12px;"><?= $t['kategori'] ?></span>
                        <small class="text-muted" style="font-size: 10px;"><?= date('d/m/y', strtotime($t['tanggal'])) ?></small>
                    </div>
                </div>
                <span class="fw-bold <?= $is_in ? 'text-success' : 'text-danger' ?>" style="font-size: 13px;">
                    <?= $is_in ? '+' : '-' ?> <?= number_format($t['nominal'], 0, ',', '.') ?>
                </span>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-center text-muted small py-3">Belum ada transaksi</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Refresh otomatis setiap 10 detik agar saldo segera update setelah di-acc Admin
    setInterval(function(){
        window.location.reload();
    }, 10000);
</script>

</body>
</html>