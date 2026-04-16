<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

// hanya data yang sedang dipinjam
$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='dipinjam'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian</title>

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

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .item:hover {
            background: #f0f9ff;
        }

        a.btn {
            background: #10b981;
            color: white;
            padding: 6px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
        }

        a.btn:hover {
            background: #059669;
        }

        .back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
        }

        .empty {
            color: #64748b;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="content">

    <h2>Pengembalian Alat</h2>

    <a class="back" href="dashboard.php">⬅ Kembali</a>

    <div class="card">

        <?php if (mysqli_num_rows($data) > 0) { ?>

            <?php while($d=mysqli_fetch_assoc($data)){ ?>
                <div class="item">
                    <div>
                        <b>ID Pinjam:</b> <?= $d['id_pinjam'] ?>
                    </div>

                    <a class="btn" href="kembali.php?id=<?= $d['id_pinjam'] ?>">
                        Kembalikan
                    </a>
                </div>
            <?php } ?>

        <?php } else { ?>
            <div class="empty">Tidak ada alat yang sedang dipinjam</div>
        <?php } ?>

    </div>

</div>

</body>
</html>