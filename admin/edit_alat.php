<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat='$id'");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE alat SET 
        id_kategori='$_POST[kategori]',
        nama_alat='$_POST[nama]',
        spesifikasi='$_POST[spesifikasi]',
        qty='$_POST[qty]'
        WHERE id_alat='$id'
    ");

    header("Location: alat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Alat</title>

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

    <h2>Edit Alat</h2>

    <form method="POST">

        <label>Kategori</label>
        <select name="kategori" required>
            <?php while($k=mysqli_fetch_assoc($kategori)){ ?>
                <option value="<?= $k['id_kategori'] ?>"
                    <?= $k['id_kategori']==$d['id_kategori']?'selected':'' ?>>
                    <?= $k['nama_kategori'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Nama Alat</label>
        <input name="nama" value="<?= $d['nama_alat'] ?>" required>

        <label>Spesifikasi</label>
        <input name="spesifikasi" value="<?= $d['spesifikasi'] ?>" required>

        <label>Qty</label>
        <input type="number" name="qty" value="<?= $d['qty'] ?>" required>

        <button name="update">Update</button>

    </form>

    <a class="back" href="alat.php">⬅ Kembali</a>

</div>

</body>
</html>