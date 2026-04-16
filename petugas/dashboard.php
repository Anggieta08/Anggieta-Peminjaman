<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>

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
        }

        p {
            color: #64748b;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>PETUGAS</h2>

    <a href="dashboard_petugas.php">Dashboard</a>
    <a href="setujui.php">Persetujuan Peminjaman</a>
    <a href="monitor.php">Monitoring Pengembalian</a>
    <a href="laporan.php">Laporan</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card">
        <h1>Dashboard Petugas</h1>
        <p>Selamat datang petugas, kelola peminjaman dan pengembalian alat di sini.</p>
    </div>

</div>

</body>
</html>