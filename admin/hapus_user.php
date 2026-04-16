<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$id = $_GET['id'];

// ambil data dulu buat log
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username FROM user WHERE id_user='$id'"));

mysqli_query($conn, "DELETE FROM user WHERE id_user='$id'");

// simpan log
tambah_log($_SESSION['id_user'], "Menghapus user: " . $data['username']);

header("Location: user.php");