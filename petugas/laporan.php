<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>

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
            margin-bottom: 20px;
            color: #3b3b3b;
            font-weight: bold;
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
        }

        .back-btn:hover {
            background: #2d3436;
        }

        .print-btn {
            padding: 8px 14px;
            background: #6c5ce7;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .print-btn:hover {
            background: #5a4bd6;
        }

        form {
            width: 90%;
            margin: auto;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        input[type="date"] {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button[type="submit"] {
            padding: 8px 14px;
            background: #00b894;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background: #019875;
        }

        table {
            width: 90%;
            margin: auto;
            margin-top: 20px;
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
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f1f0ff;
        }

        @media print {
            button, form, .back-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="top-bar">
    <a class="back-btn" href="dashboard.php">← Kembali</a>
    <button class="print-btn" onclick="window.print()">Print</button>
</div>

<h2>Laporan Peminjaman</h2>

<form method="GET">
    Dari: <input type="date" name="dari">
    Sampai: <input type="date" name="sampai">
    <button type="submit">Filter</button>
</form>

<?php
$no = 1;

if (isset($_GET['dari']) && isset($_GET['sampai'])) {
    $dari   = $_GET['dari'];
    $sampai = $_GET['sampai'];

    $query = mysqli_query($conn, "SELECT p.*, u.username, a.nama_alat 
        FROM peminjaman p
        JOIN user u ON p.id_user = u.id_user
        JOIN alat a ON p.id_alat = a.id_alat
        WHERE tgl_pinjam BETWEEN '$dari' AND '$sampai'
    ");
} else {
    $query = mysqli_query($conn, "SELECT p.*, u.username, a.nama_alat 
        FROM peminjaman p
        JOIN user u ON p.id_user = u.id_user
        JOIN alat a ON p.id_alat = a.id_alat
    ");
}
?>

<table>
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Alat</th>
    <th>Jumlah</th>
    <th>Status</th>
    <th>Tanggal</th>
</tr>

<?php while ($d = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['nama_alat'] ?></td>
    <td><?= $d['qty'] ?></td>
    <td><?= $d['status'] ?></td>
    <td><?= $d['tgl_pinjam'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>