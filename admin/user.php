<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>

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

        .btn {
            display: inline-block;
            padding: 8px 12px;
            margin: 5px 0;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-top: 15px;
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

        .action a {
            margin: 0 3px;
        }

        .hapus {
            background: #ef4444;
            padding: 5px 8px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .edit {
            background: #f59e0b;
            padding: 5px 8px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="content">

    <h2>Data User</h2>

    <a class="btn" href="dashboard.php">⬅ Kembali</a>
    <a class="btn" href="tambah_user.php">+ Tambah User</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $d['id_user'] ?></td>
            <td><?= $d['username'] ?></td>
            <td><?= $d['role'] ?></td>
            <td class="action">

                <a class="edit" href="edit_user.php?id=<?= $d['id_user'] ?>">Edit</a>

                <a class="hapus" href="hapus_user.php?id=<?= $d['id_user'] ?>" 
                   onclick="return confirm('Yakin mau hapus user ini?')">
                   Hapus
                </a>

            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>