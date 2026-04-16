<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ambil log + username
$data = mysqli_query($conn, "
    SELECT log.*, user.username 
    FROM log 
    LEFT JOIN user ON log.id_user = user.id_user
    ORDER BY log.tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log Aktivitas</title>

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

        .back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        .badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="content">

    <h2>Log Aktivitas</h2>

    <a class="back" href="dashboard.php">⬅ Kembali</a>

    <div class="card">

        <?php if (mysqli_num_rows($data) > 0) { ?>

        <table>
            <tr>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Tanggal</th>
            </tr>

            <?php while($d=mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $d['username'] ?></td>
                <td><span class="badge"><?= $d['aktivitas'] ?></span></td>
                <td><?= $d['tanggal'] ?></td>
            </tr>
            <?php } ?>

        </table>

        <?php } else { ?>
            <div class="empty">Belum ada aktivitas</div>
        <?php } ?>

    </div>

</div>

</body>
</html>