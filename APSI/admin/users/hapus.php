<?php 
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data user
    $conn->query("DELETE FROM users WHERE id = $id");
}

echo "<script>location='index.php';</script>";
?>
