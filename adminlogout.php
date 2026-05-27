<?php
// Admin logout
if (session_status() === PHP_SESSION_NONE) session_start();

unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
session_write_close();
header("Location: adminlogin.php");
exit;
?>