<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori='$id'"));

mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$id'");

tambah_log($_SESSION['id_user'], "Menghapus kategori: " . $data['nama_kategori']);

header("Location: kategori.php");