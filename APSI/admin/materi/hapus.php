<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$conn->query("DELETE FROM materi WHERE id=$id");

echo "<script>location='index.php';</script>";
