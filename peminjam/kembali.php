<?php
session_start();
include '../config/koneksi.php';
include '../function/log.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn, "SELECT * FROM peminjaman 
WHERE id_user='$id_user' AND status='dipinjam'");
?>

<h2>Pengembalian Alat</h2>

<?php while($d=mysqli_fetch_assoc($data)){ ?>
<?= $d['id_pinjam'] ?> - <?= $d['id_alat'] ?>

<a href="proses_kembali.php?id=<?= $d['id_pinjam'] ?>">
    Kembalikan
</a>
<br>
<?php } ?>