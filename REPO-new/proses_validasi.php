<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

// Pastikan hanya admin yang bisa akses (opsional, sesuaikan dengan session adminmu)
if (!isset($_SESSION['user_id'])) {
    header("Location: login_utama.php");
    exit;
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'setuju') {
    // Gunakan real_escape_string untuk keamanan ID
    $id_transaksi = $conn->real_escape_string($_GET['id']);

    // 1. Ambil data transaksi
    $query_data = $conn->query("SELECT id_user, nominal FROM setorsampah WHERE id = '$id_transaksi'");
    $data = $query_data->fetch_assoc();

    if ($data) {
        $id_user = $data['id_user'];
        $nominal = $data['nominal'];

        // 2. Jalankan Transaction
        $conn->begin_transaction();

        try {
            // A. Update status setoran jadi 'Selesai'
            // Kita gunakan WHERE id agar sangat spesifik ke satu transaksi saja
            $conn->query("UPDATE setorsampah SET status = 'Selesai' WHERE id = '$id_transaksi'");

            // B. Tambahkan saldo ke tabel users (Tabel Akun Utama)
            // Pastikan kueri ini HANYA mengupdate kolom saldo, bukan kolom lain!
            $conn->query("UPDATE users SET saldo = saldo + $nominal WHERE id = '$id_user'");

            // C. Komit perubahan
            $conn->commit();
            
            // Redirect kembali dengan pesan sukses
            echo "<script>alert('Setoran Berhasil Disetujui!'); window.location='admin_utama.php';</script>";
        } catch (Exception $e) {
            // Jika ada error, kembalikan data semula
            $conn->rollback();
            echo "Gagal memproses data: " . $e->getMessage();
        }
    } else {
        echo "Data transaksi tidak ditemukan.";
    }
}
?>