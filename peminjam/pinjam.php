<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$alat = mysqli_query($conn, "SELECT * FROM alat");

if (isset($_POST['pinjam'])) {

    $id = "P" . rand(100,999);
    $tgl = date('Y-m-d');

    $id_alat = $_POST['id_alat'];
    $qty     = $_POST['qty'];

    mysqli_query($conn, "INSERT INTO peminjaman VALUES (
        '$id',
        '$tgl',
        '$_POST[tgl_kembali]',
        '$id_alat',
        '$qty',
        '$_SESSION[id_user]',
        '',
        'menunggu'
    )");

    mysqli_query($conn, "UPDATE alat 
        SET qty = qty - $qty 
        WHERE id_alat = '$id_alat'");

    tambah_log($_SESSION['id_user'], "Mengajukan peminjaman");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajukan Peminjaman</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a, #2563eb);
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin: 8px 0;
            color: #e0f2fe;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            border-left: 5px solid #2563eb;
            max-width: 500px;
        }

        h1 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        select, input {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        button {
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Peminjam</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="alat.php">📦 Daftar Alat</a>
    <a href="pinjam.php">📑 Ajukan Peminjaman</a>
    <a href="status.php">📊 Status Peminjaman</a>
    <a href="pengembalian.php">↩️ Pengembalian</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card">

        <h1>Ajukan Peminjaman</h1>

        <form method="POST">

            <label>Alat</label>
            <select name="id_alat" required>
                <?php while($a=mysqli_fetch_assoc($alat)){ ?>
                <option value="<?= $a['id_alat'] ?>">
                    <?= $a['nama_alat'] ?>
                </option>
                <?php } ?>
            </select>

            <label>Qty</label>
            <input type="number" name="qty" required>

            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" required>

            <button name="pinjam">Pinjam</button>

        </form>

    </div>
</div>

</body>
</html>