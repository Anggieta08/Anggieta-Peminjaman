<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// simpan data
if (isset($_POST['simpan'])) {

    mysqli_query($conn, "INSERT INTO kategori VALUES (
        '$_POST[id]',
        '$_POST[nama]'
    )");

    header("Location: kategori.php");
    exit;
}

// ambil data
$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        .content {
            padding: 30px;
        }

        h2, h3 {
            color: #1e3a8a;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-bottom: 20px;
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
            padding: 10px 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        th {
            background: #2563eb;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f0f9ff;
        }

        a {
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
        }

        .hapus {
            color: #ef4444;
        }
    </style>
</head>

<body>

<div class="content">

    <h2>Data Kategori</h2>
    <a href="dashboard.php">⬅ Kembali</a>

    <!-- FORM TAMBAH -->
    <div class="card">
        <h3>Tambah Kategori</h3>

        <form method="POST">

            <label>ID Kategori</label>
            <input name="id" required>

            <label>Nama Kategori</label>
            <input name="nama" required>

            <button name="simpan">Simpan</button>

        </form>
    </div>

    <!-- TABLE -->
    <h3>Daftar Kategori</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $d['id_kategori'] ?></td>
            <td><?= $d['nama_kategori'] ?></td>
            <td>

                <a href="edit_kategori.php?id=<?= $d['id_kategori'] ?>">Edit</a> |
                <a class="hapus" 
                   href="hapus_kategori.php?id=<?= $d['id_kategori'] ?>" 
                   onclick="return confirm('Yakin mau hapus kategori ini?')">
                   Hapus
                </a>

            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>