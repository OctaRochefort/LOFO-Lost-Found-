<?php
session_start();

// Hapus semua session admin
session_unset();
session_destroy();

// logout langsung ke beranda utama
header("Location: ../index.php");
exit();
?>