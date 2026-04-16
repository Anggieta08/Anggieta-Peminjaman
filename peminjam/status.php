<?php
session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_user='$id_user'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Peminjaman</title>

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
        }

        h1 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f1f5f9;
        }

        /* STATUS COLOR */
        .menunggu {
            color: #f59e0b;
            font-weight: bold;
        }

        .disetujui {
            color: #10b981;
            font-weight: bold;
        }

        .ditolak {
            color: #ef4444;
            font-weight: bold;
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

        <h1>Status Peminjaman</h1>

        <table>
            <tr>
                <th>ID</th>
                <th>Alat</th>
                <th>Status</th>
            </tr>

            <?php while($d=mysqli_fetch_assoc($data)){ ?>

            <?php
                $statusClass = "";
                if($d['status'] == "menunggu") $statusClass = "menunggu";
                elseif($d['status'] == "disetujui") $statusClass = "disetujui";
                elseif($d['status'] == "ditolak") $statusClass = "ditolak";
            ?>

            <tr>
                <td><?= $d['id_pinjam'] ?></td>
                <td><?= $d['id_alat'] ?></td>
                <td class="<?= $statusClass ?>">
                    <?= $d['status'] ?>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>
</div>

</body>
</html>