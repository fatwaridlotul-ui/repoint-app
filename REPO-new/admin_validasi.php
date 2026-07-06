<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

// Cek Aksi Setuju
if (isset($_GET['aksi']) && $_GET['aksi'] == 'setujui') {
    $id_transaksi = $_GET['id'];

    // 1. Cari data transaksi tersebut
    $cek = $conn->query("SELECT * FROM setorsampah WHERE id = '$id_transaksi' AND status = 'Pending'");
    $data = $cek->fetch_assoc();

    if ($data) {
        $id_nasabah = $data['id_user'];
        $uang = $data['nominal'];

        // 2. Mulai proses Validasi
        $conn->begin_transaction();
        try {
            // A. Ubah status jadi Selesai
            $conn->query("UPDATE setorsampah SET status = 'Selesai' WHERE id = '$id_transaksi'");
            
            // B. Tambah saldo ke akun nasabah
            $conn->query("UPDATE users SET saldo = saldo + $uang WHERE id = '$id_nasabah'");

            $conn->commit();
            header("Location: admin_validasi.php?msg=sukses");
        } catch (Exception $e) {
            $conn->rollback();
            echo "Gagal: " . $e->getMessage();
        }
    }
}
?>

<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Nominal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $tampil = $conn->query("SELECT * FROM setorsampah WHERE status = 'Pending'");
        while($r = $tampil->fetch_assoc()):
        ?>
        <tr>
            <td><?= $r['nama'] ?></td>
            <td>Rp <?= number_format($r['nominal']) ?></td>
            <td><span class="badge bg-warning">Pending</span></td>
            <td>
                <a href="admin_validasi.php?aksi=setujui&id=<?= $r['id'] ?>" class="btn btn-success">Setujui</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>