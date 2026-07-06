<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$status = ""; // Variabel bantu untuk memicu JS

// 1. Cek Saldo Terkini
$res_masuk = $conn->query("SELECT SUM(nominal) as total FROM setorsampah WHERE id_user = '$id_user'");
$total_masuk = $res_masuk->fetch_assoc()['total'] ?? 0;

$res_keluar = $conn->query("SELECT SUM(nominal) as total FROM tarik_saldo WHERE id_user = '$id_user'");
$total_keluar = $res_keluar->fetch_assoc()['total'] ?? 0;

$saldo_saat_ini = $total_masuk - $total_keluar;

// 2. Proses Simpan Penarikan
if (isset($_POST['tarik'])) {
    $nominal_tarik = (int)$_POST['nominal'];
    $tanggal = date('Y-m-d H:i:s');

    if ($nominal_tarik > $saldo_saat_ini) {
        $status = "saldo_kurang";
    } elseif ($nominal_tarik < 5000) {
        $status = "min_penarikan";
    } else {
        $sql = "INSERT INTO tarik_saldo (id_user, nominal, tanggal) VALUES ('$id_user', '$nominal_tarik', '$tanggal')";
        if ($conn->query($sql)) {
            $status = "sukses";
            // Refresh saldo setelah ditarik untuk tampilan
            $saldo_saat_ini -= $nominal_tarik;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tarik Saldo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .card-custom { border-radius: 20px; border: none; }
        .btn-tarik { background: #dc3545; color: white; border-radius: 12px; transition: 0.3s; }
        .btn-tarik:hover { background: #bb2d3b; transform: translateY(-2px); }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card card-custom shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">💸 Tarik Saldo</h5>
                    <div class="alert alert-info py-3 border-0" style="background-color: #e3f2fd; color: #0d47a1;">
                        <small class="d-block opacity-75">Saldo kamu saat ini:</small>
                        <h4 class="fw-bold mb-0">Rp <?= number_format($saldo_saat_ini, 0, ',', '.') ?></h4>
                    </div>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label small text-muted fw-semibold">Nominal Penarikan</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-white">Rp</span>
                                <input type="number" name="nominal" class="form-control form-control-lg border-0 bg-white ps-0" placeholder="0" required>
                            </div>
                            <hr class="mt-0">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="tarik" class="btn btn-tarik btn-lg">Tarik Sekarang</button>
                            <a href="dashboard.php" class="btn btn-link text-muted text-decoration-none">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Konfigurasi SweetAlert2 Toast
const Toast = Swal.mixin({
  toast: true,
  position: 'top',
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.addEventListener('mouseenter', Swal.stopTimer)
    toast.addEventListener('mouseleave', Swal.resumeTimer)
  }
});

// Cek status dari PHP
<?php if ($status == "sukses"): ?>
    Toast.fire({
      icon: 'success',
      title: 'Penarikan Berhasil Dikirim!'
    }).then(() => {
        window.location.href = 'profile.php';
    });
<?php elseif ($status == "saldo_kurang"): ?>
    Toast.fire({
      icon: 'error',
      title: 'Saldo tidak mencukupi!'
    });
<?php elseif ($status == "min_penarikan"): ?>
    Toast.fire({
      icon: 'warning',
      title: 'Minimal tarik Rp 5.000'
    });
<?php endif; ?>
</script>

</body>
</html>