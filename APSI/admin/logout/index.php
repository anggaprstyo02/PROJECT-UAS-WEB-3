<?php
// logout.php
session_start();

// Hapus semua session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Redirect ke index.php utama (di luar folder admin)
header("Location: ../../index.php");
exit;
?>
