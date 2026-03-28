<?php
session_start();

// Jika tidak ada session username atau role bukan admin, tendang ke login
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>