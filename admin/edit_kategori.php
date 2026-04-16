<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE kategori SET 
        nama_kategori='$_POST[nama]'
        WHERE id_kategori='$id'
    ");

    header("Location: kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        .container {
            max-width: 400px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
        }

        label {
            font-size: 13px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }

        input:focus {
            border-color: #2563eb;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Kategori</h2>

    <form method="POST">

        <label>Nama Kategori</label>
        <input name="nama" value="<?= $d['nama_kategori'] ?>" required>

        <button name="update">Update</button>

    </form>

    <!-- 🔥 TOMBOL KEMBALI -->
    <a class="back" href="kategori.php">⬅ Kembali ke Data Kategori</a>

</div>

</body>
</html>