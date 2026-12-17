<?php
// LOGOUT: hapus session lalu kembali ke login
session_start();
session_destroy();
header("location: index.php");
?>
