<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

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
            background: linear-gradient(180deg, #1e3a8a, #2563eb);
            position: fixed;
            top: 0;
            left: 0;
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
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="user.php">Data User</a>
    <a href="alat.php">Data Alat</a>
    <a href="kategori.php">Kategori</a>
    <a href="peminjaman.php">Data Peminjaman</a>
    <a href="pengembalian.php">Pengembalian</a>
    <a href="log.php">Log Aktivitas</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di sistem peminjaman alat.</p>
    </div>
</div>

</body>
</html>