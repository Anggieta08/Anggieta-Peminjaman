<?php
session_start();
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monitoring Peminjaman</title>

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
            justify-content: flex-start;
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

        /* Status styling biar lebih bagus */
        td:nth-child(4) {
            font-weight: bold;
        }

        .status-menunggu {
            color: #e17055;
        }

        .status-disetujui {
            color: #00b894;
        }

        .status-ditolak {
            color: #d63031;
        }
    </style>
</head>

<body>

<div class="top-bar">
    <a class="back-btn" href="dashboard.php">← Kembali</a>
</div>

<h2>Monitoring Peminjaman</h2>

<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Alat</th>
    <th>Status</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<?php
$statusClass = "";
if($d['status'] == "menunggu") $statusClass = "status-menunggu";
elseif($d['status'] == "disetujui") $statusClass = "status-disetujui";
elseif($d['status'] == "ditolak") $statusClass = "status-ditolak";
?>

<tr>
    <td><?= $d['id_pinjam'] ?></td>
    <td><?= $d['id_user'] ?></td>
    <td><?= $d['id_alat'] ?></td>
    <td class="<?= $statusClass ?>">
        <?= $d['status'] ?>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>