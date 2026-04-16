<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

if ($_SESSION['role'] != 'petugas') {
    header("Location: ../auth/login.php");
}

$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='menunggu'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persetujuan Peminjaman</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f1ea;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #3b3b3b;
            margin-bottom: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .top-bar {
            width: 90%;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 14px;
            background: #636e72;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #2d3436;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #6c5ce7;
            color: white;
            padding: 12px;
            text-transform: uppercase;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f1f0ff;
        }

        a {
            display: inline-block;
            padding: 6px 12px;
            background: #00b894;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }

        a:hover {
            background: #019875;
        }
    </style>
</head>

<body>

<div class="top-bar">
    <a class="back-btn" href="dashboard.php">← Kembali</a>
</div>

<h2>Persetujuan Peminjaman</h2>

<table>
<tr>
    <th>ID</th>
    <th>ID User</th>
    <th>ID Alat</th>
    <th>Qty</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['id_pinjam'] ?></td>
    <td><?= $d['id_user'] ?></td>
    <td><?= $d['id_alat'] ?></td>
    <td><?= $d['qty'] ?></td>
    <td>
        <a href="acc.php?id=<?= $d['id_pinjam'] ?>">Setujui</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>