<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$pass     = $_POST['pass'];

// TANPA ROLE
$query = mysqli_query($conn, "SELECT * FROM user 
    WHERE username='$username' 
    AND pass='$pass'");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['role']    = $data['role'];

    // AUTO REDIRECT BERDASARKAN ROLE DATABASE
    if ($data['role'] == "admin") {
        header("Location: ../admin/dashboard.php");
    } elseif ($data['role'] == "petugas") {
        header("Location: ../petugas/dashboard.php");
    } elseif ($data['role'] == "peminjam") {
        header("Location: ../peminjam/dashboard.php");
    } else {
        echo "Role tidak dikenali!";
    }

} else {
    echo "Login gagal!";
}