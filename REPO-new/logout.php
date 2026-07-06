<?php
session_start();
session_unset();
session_destroy();
// Arahkan ke file yang ada fitur Daftar + Login-nya
header("Location: login_utama.php"); 
exit;
?>