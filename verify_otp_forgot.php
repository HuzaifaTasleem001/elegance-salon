<?php
// ============================================================
// FILE: source code/verify_otp_forgot.php
// Verify OTP → Send to Step 3
// ============================================================
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['fp_email'])) {
    header('Location: frontend/forgot_password.php?step=1');
    exit;
}

$email = $_SESSION['fp_email'];
$otp   = trim($_POST['otp'] ?? '');

// Check OTP
$stmt = $conn->prepare("SELECT id FROM otp_codes WHERE email = ? AND otp = ? AND used = 0 AND expires_at > NOW()");
$stmt->bind_param("ss", $email, $otp);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: frontend/forgot_password.php?step=2&err=wrong');
    exit;
}
$stmt->close();

// OTP is correct — mark as used
$used = $conn->prepare("UPDATE otp_codes SET used = 1 WHERE email = ? AND otp = ?");
$used->bind_param("ss", $email, $otp);
$used->execute();
$used->close();

// OTP verified flag in session
$_SESSION['fp_otp_verified'] = true;

// Send to Step 3
header('Location: frontend/forgot_password.php?step=3');
exit;
?>