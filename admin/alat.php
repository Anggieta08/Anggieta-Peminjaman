<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data
$data = mysqli_query($conn, "SELECT * FROM alat");
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// proses simpan
if (isset($_POST['simpan'])) {

    $id = $_POST['id'];
    $kat = $_POST['kategori'];
    $nama = $_POST['nama'];
    $spesifikasi = $_POST['spesifikasi'];
    $qty = $_POST['qty'];

    mysqli_query($conn, "INSERT INTO alat 
    VALUES ('$id','$kat','$nama','$spesifikasi','',$qty)");

    header("Location: alat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Alat</title>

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
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 14px;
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
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        tr:hover {
            background: #f0f9ff;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 12px;
        }

        .edit { background: #f59e0b; }
        .hapus { background: #ef4444; }
    </style>
</head>

<body>

<div class="content">

    <h2>Data Alat</h2>
    <a href="dashboard.php">⬅ Kembali</a>

    <!-- FORM TAMBAH ALAT -->
    <div class="card">
        <h3>Tambah Alat</h3>

        <form method="POST">

            <label>ID Alat</label>
            <input name="id" required>

            <label>Kategori</label>
            <select name="kategori" required>
                <?php 
                $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                while($k = mysqli_fetch_assoc($kategori)){ ?>
                    <option value="<?= $k['id_kategori'] ?>">
                        <?= $k['nama_kategori'] ?>
                    </option>
                <?php } ?>
            </select>

            <label>Nama Alat</label>
            <input name="nama" required>

            <label>Spesifikasi</label>
            <input name="spesifikasi" required>

            <label>Qty</label>
            <input type="number" name="qty" required>

            <button name="simpan">Simpan</button>

        </form>
    </div>

    <!-- TABLE ALAT -->
    <h3>Daftar Alat</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Qty</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $d['id_alat'] ?></td>
            <td><?= $d['nama_alat'] ?></td>
            <td><?= $d['id_kategori'] ?></td>
            <td><?= $d['qty'] ?></td>
            <td>

                <a class="btn edit" href="edit_alat.php?id=<?= $d['id_alat'] ?>">Edit</a>

                <a class="btn hapus" href="hapus_alat.php?id=<?= $d['id_alat'] ?>" 
                   onclick="return confirm('Yakin mau hapus?')">
                   Hapus
                </a>

            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>