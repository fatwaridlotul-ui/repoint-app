<?php
session_start();

// Proteksi: Pastikan nama file redirect sesuai dengan file login kamu
if (!isset($_SESSION['user_id'])) {
    header("Location: login_utama.php"); 
    exit;
}

// 1. Koneksi Database
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id_user = $_SESSION['user_id'];

// --- PERBAIKAN: Ambil data profil terbaru agar input nama tidak salah (mencegah jadi Admin) ---
$get_profile = $conn->query("SELECT u.username FROM user u WHERE u.id_login = '$id_user'");
$profile_data = $get_profile->fetch_assoc();
$default_name = !empty($profile_data['username']) ? $profile_data['username'] : ($_SESSION['username'] ?? '');

// Ambil kategori dari database secara dinamis
$kategori = [];
$res_kat = $conn->query("SELECT nama_kategori FROM kategori");
if ($res_kat && $res_kat->num_rows > 0) {
    while ($row = $res_kat->fetch_assoc()) {
        $kategori[] = $row['nama_kategori'];
    }
}

// fallback jika kategori di DB kosong
if (empty($kategori)) {
    $kategori = ["Plastik", "Kertas", "Kaca", "Logam"];
}

$status = ""; 

// ✅ HANDLE SUBMIT SETOR SAMPAH
if (isset($_POST['submit'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal   = $_POST['tanggal'];
    $kat_pilih = mysqli_real_escape_string($conn, $_POST['kategori']);
    $berat     = $_POST['berat'];
    
    // Perhitungan nominal (Estimasi)
    $nominal   = $berat * 2000;

    // HANYA INSERT KE TABEL setorsampah
    // Di sini kita TIDAK menyentuh tabel 'user' atau 'users', jadi nama profil aman.
    $sql = "INSERT INTO setorsampah (id_user, nama, alamat, tanggal, kategori, berat, nominal, status) 
            VALUES ('$id_user', '$nama', '$alamat', '$tanggal', '$kat_pilih', '$berat', '$nominal', 'Pending')";

    if ($conn->query($sql)) {
        $status = "success_setor";
    } else {
        $status = "error_db";
    }
}

// ✅ HANDLE TAMBAH KATEGORI
if (isset($_POST['tambah_jenis'])) {
    $new_jenis = mysqli_real_escape_string($conn, $_POST['new_jenis']);
    if(!empty($new_jenis)) {
        if($conn->query("INSERT INTO kategori (nama_kategori) VALUES ('$new_jenis')")) {
            $status = "success_kategori";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setor Sampah - REPO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f0fdf4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-custom { border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #2d5a27; }
        .btn-success { background-color: #198754; border: none; padding: 10px; border-radius: 10px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4">
                <form method="post">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-success">Setor Sampah ♻️</h2>
                        <p class="text-muted">Permintaan Anda akan divalidasi oleh petugas.</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Penyetor</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($default_name) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Penjemputan</label>
                        <textarea name="alamat" class="form-control" rows="2" required placeholder="Jl. Contoh No. 123..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Jemput</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Berat Sampah (kg)</label>
                            <input type="number" step="0.01" name="berat" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori Sampah</label>
                        <div class="input-group">
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach($kategori as $kat): ?>
                                    <option value="<?= $kat ?>"><?= $kat ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-outline-success" onclick="showTambahKategori()">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div id="tambah-kategori-div" class="card bg-light p-3 mb-3" style="display:none;">
                        <label class="form-label small">Nama Kategori Baru</label>
                        <div class="input-group">
                            <input type="text" name="new_jenis" id="input_new_jenis" class="form-control form-control-sm" placeholder="Misal: Kaleng">
                            <button type="submit" name="tambah_jenis" class="btn btn-success btn-sm px-3">Tambah</button>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 mb-4 shadow-sm" style="font-size: 0.85rem;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Status awal adalah <strong>Pending</strong>. Petugas akan datang untuk menimbang dan mencairkan saldo Anda.
                    </div>

                    <div class="d-flex gap-2">
                        <a href="dashboard.php" class="btn btn-light w-50 border fw-semibold">Kembali</a>
                        <button type="submit" name="submit" class="btn btn-success w-50 fw-bold shadow-sm">Kirim Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showTambahKategori() {
    const el = document.getElementById("tambah-kategori-div");
    el.style.display = (el.style.display === "none") ? "block" : "none";
}

<?php if ($status == "success_setor"): ?>
    Swal.fire({
        title: 'Berhasil Dikirim!',
        text: 'Petugas REPO akan segera datang. Saldo akan masuk setelah divalidasi.',
        icon: 'success',
        confirmButtonColor: '#198754'
    }).then(() => {
        window.location.href = 'dashboard.php';
    });
<?php elseif ($status == "success_kategori"): ?>
    Swal.fire({
        title: 'Sukses!',
        text: 'Kategori baru telah ditambahkan.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
<?php elseif ($status == "error_db"): ?>
    Swal.fire({
        title: 'Error!',
        text: 'Gagal menyimpan data ke database.',
        icon: 'error'
    });
<?php endif; ?>
</script>

</body>
</html>