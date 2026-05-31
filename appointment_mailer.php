<?php
// ============================================================
// FILE: source code/appointment_mailer.php
// THIS FILE: Sends appointment emails
// Include wherever email is needed
// ============================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// Gmail SMTP Settings
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
define('AM_SMTP_HOST', 'smtp.gmail.com');
define('AM_SMTP_PORT', 587);
define('AM_SMTP_USER', 'huzaifatasleem5@gmail.com');
define('AM_SMTP_PASS', 'teaxjxcpcjuazfue');
define('AM_MAIL_FROM', 'huzaifatasleem5@gmail.com');
define('AM_FROM_NAME', 'Elegance Salon');
define('ADMIN_EMAIL',  'huzaifatasleem9@gmail.com');
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

function sendMail($to, $toName, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = AM_SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = AM_SMTP_USER;
        $mail->Password   = AM_SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = AM_SMTP_PORT;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom(AM_MAIL_FROM, AM_FROM_NAME);
        $mail->addAddress($to, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}

// ─── Email Templates ──────────────────────────────────────

function emailHeader() {
    return "
    <div style='font-family:Arial,sans-serif; max-width:560px; margin:0 auto;'>
    <div style='background:#1a1a1a; padding:25px; text-align:center;'>
        <h1 style='color:#BF9456; margin:0; font-size:24px;'>✂ Elegance Salon</h1>
        <p style='color:#aaa; margin:4px 0 0; font-size:12px;'>Premium Beauty Experience</p>
    </div>
    <div style='background:#fff; padding:30px; border:1px solid #eee;'>";
}

function emailFooter() {
    return "
    </div>
    <div style='background:#f9f9f9; padding:14px; text-align:center; border-top:1px solid #eee;'>
        <p style='color:#bbb; font-size:11px; margin:0;'>© 2025 Elegance Salon | Automated email — do not reply</p>
    </div>
    </div>";
}

function appointmentTable($name, $service, $date, $shift, $time, $stylist, $phone) {
    return "
    <table style='width:100%; border-collapse:collapse; margin-top:15px;'>
        <tr style='background:#f8f3e8;'>
            <td style='padding:10px 14px; font-weight:700; color:#555; width:40%; border:1px solid #eee;'>Customer</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$name</td>
        </tr>
        <tr>
            <td style='padding:10px 14px; font-weight:700; color:#555; border:1px solid #eee;'>Service</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$service</td>
        </tr>
        <tr style='background:#f8f3e8;'>
            <td style='padding:10px 14px; font-weight:700; color:#555; border:1px solid #eee;'>Date</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$date</td>
        </tr>
        <tr>
            <td style='padding:10px 14px; font-weight:700; color:#555; border:1px solid #eee;'>Shift / Time</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$shift — $time</td>
        </tr>
        <tr style='background:#f8f3e8;'>
            <td style='padding:10px 14px; font-weight:700; color:#555; border:1px solid #eee;'>Stylist</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$stylist</td>
         </tr>
        <tr>
            <td style='padding:10px 14px; font-weight:700; color:#555; border:1px solid #eee;'>Phone</td>
            <td style='padding:10px 14px; color:#333; border:1px solid #eee;'>$phone</td>
         </tr>
     </table>";
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// 1. EMAIL TO ADMIN — when a new appointment arrives
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
function sendAdminNewAppointmentEmail($name, $email, $phone, $service, $date, $shift, $time, $stylist) {
    $table = appointmentTable($name, $service, $date, $shift, $time, $stylist, $phone);
    $body  = emailHeader() . "
        <h2 style='color:#1a1a1a; margin-bottom:5px;'>📅 New Appointment Received!</h2>
        <p style='color:#666; font-size:14px;'>A new appointment has been booked. Details:</p>
        <p style='color:#666; font-size:13px;'><strong>Customer Email:</strong> $email</p>
        $table
        <div style='background:#fff8e1; border-left:4px solid #BF9456; padding:12px; border-radius:6px; margin-top:20px;'>
            <p style='margin:0; color:#666; font-size:13px;'>
                ⚡ Go to admin dashboard and <strong>Confirm</strong> or <strong>Cancel</strong> this appointment.
            </p>
        </div>
    " . emailFooter();

    return sendMail(ADMIN_EMAIL, 'Admin', '📅 New Appointment — Elegance Salon', $body);
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// 2. EMAIL TO USER — when admin confirms
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
function sendUserConfirmedEmail($name, $email, $phone, $service, $date, $shift, $time, $stylist) {
    $table = appointmentTable($name, $service, $date, $shift, $time, $stylist, $phone);
    $body  = emailHeader() . "
        <div style='text-align:center; margin-bottom:20px;'>
            <div style='font-size:50px;'>🎉</div>
            <h2 style='color:#28a745; margin:10px 0 5px;'>Appointment Confirmed!</h2>
            <p style='color:#666; font-size:14px;'>Hello <strong>$name</strong>! Your appointment has been confirmed.</p>
        </div>
        $table
        <div style='background:#d4edda; border-left:4px solid #28a745; padding:12px; border-radius:6px; margin-top:20px;'>
            <p style='margin:0; color:#155724; font-size:13px;'>
                ✅ Please come on time. If you face any issue, contact: <strong>+92 300 1234567</strong>
            </p>
        </div>
    " . emailFooter();

    return sendMail($email, $name, '✅ Appointment Confirmed — Elegance Salon', $body);
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// 3. EMAIL TO USER — when admin cancels
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
function sendUserCancelledEmail($name, $email, $phone, $service, $date, $shift, $time, $stylist) {
    $table = appointmentTable($name, $service, $date, $shift, $time, $stylist, $phone);
    $body  = emailHeader() . "
        <div style='text-align:center; margin-bottom:20px;'>
            <div style='font-size:50px;'>😔</div>
            <h2 style='color:#dc3545; margin:10px 0 5px;'>Appointment Cancelled</h2>
            <p style='color:#666; font-size:14px;'>Hello <strong>$name</strong>! Unfortunately, your appointment has been cancelled.</p>
        </div>
        $table
        <div style='background:#f8d7da; border-left:4px solid #dc3545; padding:12px; border-radius:6px; margin-top:20px;'>
            <p style='margin:0; color:#721c24; font-size:13px;'>
                ❌ If you have any issue, please contact us: <strong>+92 300 1234567</strong><br>
                Visit the website to book another appointment.
            </p>
        </div>
    " . emailFooter();

    return sendMail($email, $name, '❌ Appointment Cancelled — Elegance Salon', $body);
}
?>