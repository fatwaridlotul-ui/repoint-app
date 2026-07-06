<?php
session_start();
$conn = new mysqli("localhost", "root", "", "reponew");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim(mysqli_real_escape_string($conn, $_POST['password']));

    $sql_check = "SELECT * FROM users WHERE email='$email'";
    $result_check = $conn->query($sql_check);

    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<body style="background-color: #cfe8b4; font-family: Arial;">'; 

    if ($result_check->num_rows > 0) {
        $row = $result_check->fetch_assoc();
        if ($row['password'] == $password) {
            // --- LOGIN SUKSES ---
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['status']  = "login";
            $_SESSION['role']    = $row['role']; // MENYIMPAN ROLE (0 atau 1)

            // Tentukan tujuan redirect berdasarkan ROLE
            $redirect_page = ($row['role'] == 1) ? 'admin_dashboard.php' : 'dashboard.php';

            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: 'Selamat datang kembali!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = '$redirect_page';
                });
            </script>";
        } else {
            // --- PASSWORD SALAH ---
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Password yang Anda masukkan salah!',
                    confirmButtonColor: '#1A5D1A'
                }).then(function() {
                    window.location = 'login_utama.php';
                });
            </script>";
        }
    } else {
        // --- PROSES DAFTAR OTOMATIS (Default Role 0) ---
        $sql_insert_login = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', 0)";
        
        if ($conn->query($sql_insert_login) === TRUE) {
            $new_user_id = $conn->insert_id; 
            
            // Masukkan nama lengkap ke tabel profil (user)
            $conn->query("INSERT INTO user (id_login, username) VALUES ('$new_user_id', '$username')");

            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['status']  = "login";
            $_SESSION['role']    = 0; // Member baru otomatis role 0

            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Akun Berhasil Dibuat!',
                    text: 'Selamat bergabung di REPO!',
                    confirmButtonColor: '#1A5D1A'
                }).then(function() {
                    window.location = 'dashboard.php';
                });
            </script>";
        }
    }
    echo '</body>';
}
?>