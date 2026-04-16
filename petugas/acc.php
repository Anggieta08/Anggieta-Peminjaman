<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE peminjaman 
SET status='dipinjam' 
WHERE id_pinjam='$id'");

tambah_log($_SESSION['id_user'], "Menyetujui peminjaman ID $id");

header("Location: setujui.php");