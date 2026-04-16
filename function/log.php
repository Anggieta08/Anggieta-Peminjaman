<?php
include '../config/koneksi.php';

function tambah_log($id_user, $aktivitas) {
    global $conn;
    mysqli_query($conn, "INSERT INTO log (id_user, aktivitas) 
    VALUES ('$id_user','$aktivitas')");
}
?>