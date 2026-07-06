<?php
session_start();

// 1. Koneksi Database
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Proteksi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 3. Ambil ID dari URL (id yang dikirim dari riwayat.php)
if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit;
}

$id_transaksi = $_GET['id'];
$id_user_login = $_SESSION['user_id'];

// 4. Ambil data detail (Pastikan id_user cocok agar aman)
$query = "SELECT * FROM setorsampah WHERE id = '$id_transaksi' AND id_user = '$id_user_login'";
$result = $conn->query($query);
$data = $result->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='riwayat.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Setoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success-subtle">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-center">📄 Detail Setoran</h4>
                    <hr>
                    
                    <div class="mb-4">
                        <label class="text-muted small d-block">Nama Pengirim</label>
                        <span class="fw-bold"><?= $data['nama'] ?></span>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="text-muted small d-block">Tanggal</label>
                            <span class="fw-bold"><?= date('d F Y', strtotime($data['tanggal'])) ?></span>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small d-block">Kategori</label>
                            <span class="badge bg-success"><?= $data['kategori'] ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small d-block">Berat Barang</label>
                        <span class="fw-bold"><?= $data['berat'] ?> kg</span>
                    </div>

                    <div class="mb-4 text-bg-light p-3 rounded-3">
                        <label class="text-muted small d-block">Alamat Penjemputan</label>
                        <p class="mb-0 text-dark" style="font-size: 14px;"><?= $data['alamat'] ?></p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-success bg-opacity-10 p-3 rounded-3 mb-4">
                        <span class="fw-bold text-success">Total Pendapatan</span>
                        <h4 class="mb-0 fw-bold text-success">Rp <?= number_format($data['nominal'], 0, ',', '.') ?></h4>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="riwayat.php" class="btn btn-success rounded-3">Kembali ke Riwayat</a>
                        <button onclick="window.print()" class="btn btn-outline-secondary rounded-3">Cetak Bukti</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>