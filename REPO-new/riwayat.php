<?php
session_start(); 

// 1. Koneksi ke database
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Proteksi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user_login = $_SESSION['user_id'];

// 3. AMBIL NAMA TERBARU (Agar tidak mengandalkan Session lama yang mungkin kosong)
$query_user = $conn->query("SELECT u.username FROM users acc LEFT JOIN user u ON acc.id = u.id_login WHERE acc.id = '$id_user_login'");
$user_data = $query_user->fetch_assoc();
$display_name = !empty($user_data['username']) ? $user_data['username'] : ($_SESSION['username'] ?? 'User');

// 4. QUERY GABUNGAN (Setor + Tarik)
// Menggunakan UNION agar semua transaksi muncul di satu tempat
$sql = "
    SELECT id, 'Setor Sampah' AS jenis, tanggal, nominal, 'masuk' AS tipe
    FROM setorsampah
    WHERE id_user = '$id_user_login'
    
    UNION ALL
    
    SELECT id, 'Tarik Saldo' AS jenis, tanggal, nominal, 'keluar' AS tipe
    FROM tarik_saldo
    WHERE id_user = '$id_user_login'
    
    ORDER BY tanggal DESC
";

$data = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-transaksi { border-radius: 12px; transition: 0.3s; }
        .card-transaksi:hover { background-color: #f8f9fa; }
        .btn-detail { font-size: 11px; border-radius: 50px; }
    </style>
</head>

<body class="bg-success-subtle">

<div class="container py-4">

    <div class="text-center mb-4">
        <h4 class="fw-bold">📄 Riwayat Transaksi</h4>
        <p class="text-muted">Menampilkan aktivitas milik: <span class="text-success fw-bold"><?= htmlspecialchars($display_name) ?></span></p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">

            <?php if ($data && $data->num_rows > 0): ?>
                
                <?php while($row = $data->fetch_assoc()): ?>

                    <div class="card mb-3 shadow-sm border-0 card-transaksi">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="<?= $row['tipe'] == 'keluar' ? 'text-danger' : 'text-dark' ?>">
                                    <?= $row['jenis'] ?>
                                </strong><br>
                                <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal'])) ?></small>
                            </div>

                            <div class="text-end">
                                <div>
                                    <?php if ($row['tipe'] == 'masuk'): ?>
                                        <span class="text-success fw-bold">
                                            +Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-danger fw-bold">
                                            -Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php 
                                    $link_detail = ($row['jenis'] == 'Setor Sampah') ? 'detail_setor.php' : 'detail_tarik.php';
                                ?>
                                <a href="<?= $link_detail ?>?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success mt-2 btn-detail">
                                    Lihat Detail >
                                </a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="alert alert-warning text-center shadow-sm border-0">
                    Belum ada riwayat transaksi.
                </div>

            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="dashboard.php" class="btn btn-success px-5 rounded-pill shadow-sm">Kembali</a>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>