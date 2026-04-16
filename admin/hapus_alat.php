<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_alat FROM alat WHERE id_alat='$id'"));

mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");

tambah_log($_SESSION['id_user'], "Menghapus alat: " . $data['nama_alat']);

header("Location: alat.php");