<?php
// ============================================================
// FILE: source code/reset_process.php
// Update new password in database
// ============================================================
session_start();
include 'db_connect.php';

// Security check
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || empty($_SESSION['fp_email'])
    || empty($_SESSION['fp_otp_verified'])) {
    header('Location: frontend/forgot_password.php?step=1');
    exit;
}

$email    = $_SESSION['fp_email'];
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm']  ?? '';

// Validation
if (strlen($password) < 6) {
    header('Location: frontend/forgot_password.php?step=3&err=short');
    exit;
}
if ($password !== $confirm) {
    header('Location: frontend/forgot_password.php?step=3&err=mismatch');
    exit;
}

// Update password
$hash = password_hash($password, PASSWORD_DEFAULT);
$upd  = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$upd->bind_param("ss", $hash, $email);
$upd->execute();
$upd->close();

// Clear session
unset($_SESSION['fp_email']);
unset($_SESSION['fp_otp_verified']);

// Success
header('Location: frontend/forgot_password.php?step=done');
exit;
?>