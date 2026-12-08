<?php

session_start();

// Hapus semua data session
session_destroy();

// Redirect ke beranda dengan status logout
header('Location: index.php?status=logout');
exit;

?>
