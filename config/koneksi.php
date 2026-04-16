<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ukk2026_anggieta_septiany_effendi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>