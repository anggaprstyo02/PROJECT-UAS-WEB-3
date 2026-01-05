<?php
$host = "localhost";
$user = "root";     // username MySQL
$pass = "";         // password MySQL
$db   = "db_tk_alharaki";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
