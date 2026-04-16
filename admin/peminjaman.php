<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data peminjaman + user
$data = mysqli_query($conn, "
    SELECT p.*, u.username 
    FROM peminjaman p
    JOIN user u ON p.id_user = u.id_user
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        .content {
            padding: 30px;
        }

        h2 {
            color: #1e3a8a;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-top: 15px;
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

        .back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
        }

        .status {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            color: white;
        }

        .menunggu { background: #f59e0b; }
        .disetujui { background: #2563eb; }
        .dipinjam { background: #10b981; }
        .dikembalikan { background: #6b7280; }
    </style>
</head>

<body>

<div class="content">

    <h2>Data Peminjaman</h2>

    <a class="back" href="dashboard.php">⬅ Kembali</a>

    <div class="card">

        <table>
            <tr>
                <th>ID Pinjam</th>
                <th>User</th>
                <th>Status</th>
            </tr>

            <?php while($d=mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $d['id_pinjam'] ?></td>
                <td><?= $d['username'] ?></td>
                <td>
                    <span class="status <?= $d['status'] ?>">
                        <?= $d['status'] ?>
                    </span>
                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>