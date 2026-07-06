<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

// 1. Proteksi Admin (DIPERKETAT: Cek Session ID dan Role secara spesifik)
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header("Location: login_utama.php");
    exit();
}

// Ambil data admin yang sedang login agar nama di dashboard tidak tertukar
$id_admin = $_SESSION['user_id'];

// 2. Handle Logika Setujui
if (isset($_GET['aksi']) && $_GET['aksi'] == 'setuju') {
    $id_transaksi = $_GET['id'];
    
    $stmt = $conn->prepare("SELECT id_user, nominal FROM setorsampah WHERE id = ?");
    $stmt->bind_param("i", $id_transaksi);
    $stmt->execute();
    $trx = $stmt->get_result()->fetch_assoc();
    
    if ($trx) {
        $id_nasabah = $trx['id_user'];
        $nominal = $trx['nominal'];
        
        $conn->begin_transaction();
        try {
            // Update status transaksi
            $conn->query("UPDATE setorsampah SET status = 'Selesai' WHERE id = '$id_transaksi'");
            // Tambah saldo ke nasabah yang bersangkutan
            $conn->query("UPDATE users SET saldo = saldo + $nominal WHERE id = '$id_nasabah'");
            
            $conn->commit();
            $_SESSION['notif_sukses'] = "Saldo berhasil dikirim ke Nasabah!";
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['notif_error'] = "Gagal memproses transaksi.";
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}

// 3. Data Statistik
// Menghitung nasabah (role = 0)
$res_n = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 0");
$total_nasabah = ($res_n) ? $res_n->fetch_assoc()['total'] : 0;

// Menghitung total berat sampah (status Selesai)
$res_s = $conn->query("SELECT SUM(berat) as total FROM setorsampah WHERE status = 'Selesai'");
$total_sampah = ($res_s->fetch_assoc()['total']) ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RepoNew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .admin-card { border-radius: 15px; border: none; transition: 0.3s; cursor: pointer; }
        .admin-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .navbar { background: #1a1a1a !important; border-bottom: 3px solid #198754; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">♻️ Admin Dashboard - ID: <?= $id_admin ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row" id="stat-section">
        <div class="col-md-4 mb-3">
            <div class="card admin-card bg-primary text-white p-3 shadow-sm" onclick="tampilNasabah()">
                <h6 class="opacity-75 small text-uppercase fw-bold">Total Nasabah</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0"><?= $total_nasabah ?> <small style="font-size: 14px;">Orang</small></h2>
                    <i class="bi bi-people-fill fs-1 opacity-25"></i>
                </div>
                <small class="mt-2 d-block opacity-75"><i class="bi bi-info-circle me-1"></i> Klik lihat semua</small>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card admin-card bg-success text-white p-3 shadow-sm" style="cursor: default;">
                <h6 class="opacity-75 small text-uppercase fw-bold">Sampah Terkumpul</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0"><?= number_format($total_sampah, 1) ?> <small style="font-size: 14px;">Kg</small></h2>
                    <i class="bi bi-trash3-fill fs-1 opacity-25"></i>
                </div>
                <small class="mt-2 d-block opacity-75">Status: Selesai</small>
            </div>
        </div>
    </div>

    <div class="card admin-card mt-4 shadow-sm" style="cursor: default;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Antrean Setoran Masuk</h5>
            <div class="table-responsive" id="admin-table-content">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nasabah</th>
                            <th>Kategori</th>
                            <th>Berat</th>
                            <th>Nominal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_setor = $conn->query("SELECT * FROM setorsampah WHERE status = 'Pending' ORDER BY id DESC");
                        if ($query_setor && $query_setor->num_rows > 0):
                            while($row = $query_setor->fetch_assoc()):
                        ?>
                        <tr>
                            <td><strong><?= $row['nama'] ?></strong></td>
                            <td><span class="badge bg-light text-dark border"><?= $row['kategori'] ?></span></td>
                            <td><?= $row['berat'] ?> Kg</td>
                            <td class="text-success fw-bold">Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <button onclick="validasiSetoran(<?= $row['id'] ?>, '<?= $row['nama'] ?>')" class="btn btn-success btn-sm px-4 fw-bold rounded-pill">Setujui</button>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-5">Belum ada antrean masuk</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNasabah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header p-4 pb-0 border-0">
                <h5 class="fw-bold">Daftar Nasabah Terdaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Username</th>
                                <th>Kontak</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Perbaikan SQL: Pastikan memanggil 'nomor', bukan 'phone'
                            $list_user = $conn->query("SELECT u.email, u.nomor, u.saldo, p.username 
                                                      FROM users u 
                                                      LEFT JOIN user p ON u.id = p.id_login 
                                                      WHERE u.role = 0");
                            if($list_user && $list_user->num_rows > 0):
                                while($u = $list_user->fetch_assoc()):
                            ?>
                            <tr>
                                <td><strong><?= $u['username'] ?? 'Nasabah Baru' ?></strong></td>
                                <td class="small text-muted"><?= $u['email'] ?><br><?= $u['nomor'] ?></td>
                                <td class="text-end fw-bold text-success">Rp <?= number_format($u['saldo'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function refreshAdminData() {
    fetch(window.location.href).then(r => r.text()).then(html => {
        let doc = new DOMParser().parseFromString(html, 'text/html');
        // Hanya update bagian tabel dan statistik tanpa me-refresh seluruh halaman
        if(document.getElementById('stat-section') && doc.getElementById('stat-section')){
            document.getElementById('stat-section').innerHTML = doc.getElementById('stat-section').innerHTML;
        }
        if(document.getElementById('admin-table-content') && doc.getElementById('admin-table-content')){
            document.getElementById('admin-table-content').innerHTML = doc.getElementById('admin-table-content').innerHTML;
        }
    });
}
setInterval(refreshAdminData, 5000);

function tampilNasabah() {
    new bootstrap.Modal(document.getElementById('modalNasabah')).show();
}

function validasiSetoran(id, nama) {
    Swal.fire({
        title: 'Setujui Setoran?',
        text: "Saldo akan masuk ke akun " + nama,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        confirmButtonText: 'Ya, Setujui!'
    }).then((result) => {
        if (result.isConfirmed) window.location.href = "admin_dashboard.php?aksi=setuju&id=" + id;
    })
}

<?php if (isset($_SESSION['notif_sukses'])): ?>
    Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= $_SESSION['notif_sukses'] ?>', timer: 2000, showConfirmButton: false });
<?php unset($_SESSION['notif_sukses']); endif; ?>
</script>
</body>
</html>