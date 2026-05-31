<?php
// ============================================================
// FILE: source code/resend_otp_forgot.php
// Generate new OTP and send again
// ============================================================
session_start();
include 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$SMTP_HOST      = 'smtp.gmail.com';
$SMTP_PORT      = 587;
$SMTP_USER      = 'huzaifatasleem5@gmail.com';
$SMTP_PASS      = 'teaxjxcpcjuazfue';
$MAIL_FROM      = 'huzaifatasleem5@gmail.com';
$MAIL_FROM_NAME = 'Elegance Salon';

if (empty($_SESSION['fp_email'])) {
    header('Location: frontend/forgot_password.php?step=1');
    exit;
}

$email = $_SESSION['fp_email'];

$stmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($uname);
$stmt->fetch();
$stmt->close();

// Generate new OTP
$otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

$del = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
$del->bind_param("s", $email);
$del->execute();
$del->close();

// ✅ FIX: Use MySQL NOW()
$ins = $conn->prepare("INSERT INTO otp_codes (email, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
$ins->bind_param("ss", $email, $otp);
$ins->execute();
$ins->close();

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = $SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = $SMTP_USER;
    $mail->Password   = $SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($MAIL_FROM, $MAIL_FROM_NAME);
    $mail->addAddress($email, $uname);
    $mail->isHTML(true);
    $mail->Subject = 'New OTP — Elegance Salon';
    $mail->Body = "
    <div style='font-family:Arial,sans-serif; max-width:500px; margin:0 auto;'>
        <div style='background:#1a1a1a; padding:25px; text-align:center;'>
            <h1 style='color:#C69A5A; margin:0;'>✂ Elegance Salon</h1>
        </div>
        <div style='background:#fff; padding:35px 30px; text-align:center;'>
            <h2 style='color:#1a1a1a;'>New OTP</h2>
            <p style='color:#555;'>Hello $uname! Your new OTP is:</p>
            <div style='background:#f8f3e8; border:2px dashed #C69A5A; border-radius:15px; padding:20px; display:inline-block; margin:20px 0;'>
                <h1 style='margin:0; font-size:52px; font-weight:800; color:#C69A5A; letter-spacing:12px;'>$otp</h1>
            </div>
            <p style='color:#888; font-size:13px;'>⏰ This OTP will expire in 10 minutes.</p>
        </div>
    </div>";
    $mail->AltBody = "New OTP: $otp";

    $mail->send();
    header('Location: frontend/forgot_password.php?step=2&msg=resent');
    exit;

} catch (Exception $e) {
    header('Location: frontend/forgot_password.php?step=2&err=mailfail');
    exit;
}
?>