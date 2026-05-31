<?php
// auth_stylist.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'stylist') {
    header("Location: ../frontend/index.php");
    exit;
}
?>
