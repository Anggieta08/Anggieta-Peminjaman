<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE peminjaman 
SET status='dikembalikan' WHERE id_pinjam='$id'");

header("Location: pengembalian.php");