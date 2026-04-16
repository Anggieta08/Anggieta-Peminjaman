<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

// ambil data dulu
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_pinjam='$id'"));

// kembalikan stok
mysqli_query($conn, "UPDATE alat 
SET qty = qty + $data[qty] 
WHERE id_alat = '$data[id_alat]'");

// update status
mysqli_query($conn, "UPDATE peminjaman 
SET status='dikembalikan' 
WHERE id_pinjam='$id'");

// balik ke dashboard
header("Location: dashboard.php");
exit;