<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id'");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE user SET 
        username='$_POST[username]',
        pass='$_POST[pass]',
        role='$_POST[role]',
        nama_lengkap='$_POST[nama]',
        identitas='$_POST[identitas]',
        no_hp='$_POST[hp]'
        WHERE id_user='$id'
    ");

    tambah_log($_SESSION['id_user'], "Mengedit user");

    header("Location: user.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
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

        input, select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }

        input:focus, select:focus {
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

    <h2>Edit User</h2>

    <form method="POST">

        <label>Username</label>
        <input name="username" value="<?= $d['username'] ?>" required>

        <label>Password</label>
        <input name="pass" value="<?= $d['pass'] ?>" required>

        <label>Role</label>
        <select name="role">
            <option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="petugas" <?= $d['role']=='petugas'?'selected':'' ?>>Petugas</option>
            <option value="peminjam" <?= $d['role']=='peminjam'?'selected':'' ?>>Peminjam</option>
        </select>

        <label>Nama Lengkap</label>
        <input name="nama" value="<?= $d['nama_lengkap'] ?>">

        <label>Identitas</label>
        <input name="identitas" value="<?= $d['identitas'] ?>">

        <label>No HP</label>
        <input name="hp" value="<?= $d['no_hp'] ?>">

        <button name="update">Update</button>

    </form>

    <!-- 🔥 TOMBOL KEMBALI -->
    <a class="back" href="user.php">⬅ Kembali ke Data User</a>

</div>

</body>
</html>