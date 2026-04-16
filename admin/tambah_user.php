<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {

    mysqli_query($conn, "INSERT INTO user VALUES (
        '$_POST[id_user]',
        '$_POST[username]',
        '$_POST[pass]',
        '$_POST[role]',
        '$_POST[nama]',
        '$_POST[identitas]',
        '$_POST[hp]',
        NULL
    )");

    tambah_log($_SESSION['id_user'], "Menambah user");

    header("Location: user.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>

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
            outline: none;
        }

        input:focus, select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 5px rgba(37,99,235,0.3);
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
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

    <h2>Tambah User</h2>

    <form method="POST">

        <label>ID User</label>
        <input name="id_user" required>

        <label>Username</label>
        <input name="username" required>

        <label>Password</label>
        <input type="password" name="pass" required>

        <label>Role</label>
        <select name="role">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="peminjam">Peminjam</option>
        </select>

        <label>Nama Lengkap</label>
        <input name="nama">

        <label>Identitas</label>
        <input name="identitas">

        <label>No HP</label>
        <input name="hp">

        <button class="btn" name="submit">Simpan</button>

    </form>

    <a class="back" href="user.php">⬅ Kembali</a>

</div>

</body>
</html>