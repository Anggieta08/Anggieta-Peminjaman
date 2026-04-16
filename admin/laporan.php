<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<h2>Laporan Peminjaman</h2>

<form method="GET">
    Dari: <input type="date" name="dari">
    Sampai: <input type="date" name="sampai">
    <button type="submit">Filter</button>
</form>
<br>

<!-- 🔥 TAMBAHIN DI SINI -->
<button onclick="window.print()">Print</button>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Alat</th>
    <th>Jumlah</th>
    <th>Status</th>
    <th>Tanggal</th>
</tr>

<?php
$no = 1;

if (isset($_GET['dari']) && isset($_GET['sampai'])) {
    $dari   = $_GET['dari'];
    $sampai = $_GET['sampai'];

    $query = mysqli_query($conn, "SELECT p.*, u.username, a.nama_alat 
        FROM peminjaman p
        JOIN user u ON p.id_user = u.id_user
        JOIN alat a ON p.id_alat = a.id_alat
        WHERE tanggal_pinjam BETWEEN '$dari' AND '$sampai'
    ");
} else {
    $query = mysqli_query($conn, "SELECT p.*, u.username, a.nama_alat 
        FROM peminjaman p
        JOIN user u ON p.id_user = u.id_user
        JOIN alat a ON p.id_alat = a.id_alat
    ");
}

while ($d = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['nama_alat'] ?></td>
    <td><?= $d['qty'] ?></td>
    <td><?= $d['status'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>
</tr>

<?php } ?>
</table>
<style>
@media print {
    button, form {
        display: none;
    }
}
</style>