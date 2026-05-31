<?php
// auth_admin.php
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role'])) {
    header("Location: ../frontend/index.php");
    exit;
}
// Allow admin, receptionist, stylist for backend area — restrict actions inside pages when needed
if (!in_array($_SESSION['role'], ['admin','receptionist','stylist'])) {
    echo "Access denied.";
    exit;
}
?>
