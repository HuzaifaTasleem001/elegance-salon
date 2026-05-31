<?php
// signup_process.php
session_start();
include 'db_connect.php';

// ✅ STYLISH ALERT FUNCTION - styling professional, wording original
function showStylishAlert($message, $type = 'error', $redirect = null) {
    $title = '';
    $icon = '';
    
    switch($type) {
        case 'error':
            $icon = '❌';
            $title = 'Error';
            break;
        case 'success':
            $icon = '✅';
            $title = 'Success';
            break;
        case 'warning':
            $icon = '⚠️';
            $title = 'Warning';
            break;
        case 'info':
            $icon = 'ℹ️';
            $title = 'Information';
            break;
    }
    
    echo <<<HTML
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Elegance Salon</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            body {
                background: #c9b71a;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }
            
            .alert-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(0, 0, 0, 0.9);
                backdrop-filter: blur(5px);
                z-index: 9999;
                animation: fadeIn 0.3s ease;
            }
            
            .alert-box {
                background: #ffffff;
                border-radius: 20px;
                padding: 30px 40px;
                max-width: 450px;
                width: 90%;
                text-align: center;
                box-shadow: 0 20px 60px rgba(255,255,255,0.1);
                animation: slideUp 0.4s ease;
                border-top: 8px solid #000000;
            }
            
            .alert-icon {
                font-size: 50px;
                margin-bottom: 15px;
            }
            
            .alert-title {
                font-size: 24px;
                font-weight: 600;
                color: #000000;
                margin-bottom: 10px;
            }
            
            .alert-message {
                font-size: 16px;
                color: #000000;
                line-height: 1.6;
                margin-bottom: 25px;
                padding: 0 10px;
                white-space: pre-line;
                font-weight: 400;
            }
            
            .alert-button {
                background: #000000;
                color: #ffffff;
                border: none;
                padding: 12px 40px;
                border-radius: 50px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            }
            
            .alert-button:hover {
                background: #333333;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.5);
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            @keyframes slideUp {
                from {
                    transform: translateY(50px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        </style>
    </head>
    <body>
        <div class="alert-container">
            <div class="alert-box">
                <div class="alert-icon">$icon</div>
                <div class="alert-title">$title</div>
                <div class="alert-message">$message</div>
                <button class="alert-button" onclick="redirect()">OK</button>
            </div>
        </div>
        
        <script>
            function redirect() {
                window.location.href = '$redirect';
            }
            
            // Auto redirect after 3 seconds
            setTimeout(redirect, 4000);
        </script>
    </body>
    </html>
HTML;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showStylishAlert('⚠️ Invalid request method!', 'warning', 'frontend/index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// ✅ Condition exactly original - only styling professional
if ($name === '' || $email === '' || $password === '' || $password !== $confirm) {
    showStylishAlert('❌ Invalid signup data or passwords do not match.', 'error', 'frontend/index.php');
    exit;
}

// Check existing user - same as original code
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    showStylishAlert('❌ Email already registered.', 'error', 'frontend/index.php?signup');
    exit;
}
$stmt->close();

// Insert new user - same as original code
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'client')");
$stmt->bind_param("sss", $name, $email, $hash);

if ($stmt->execute()) {
    // Success - styling professional, wording original
    showStylishAlert('✅ Registration Successful! Please login.', 'success', 'frontend/index.php?msg=registered');
    exit;
} else {
    // Error - styling professional, wording original
    $error = addslashes($conn->error);
    showStylishAlert('❌ Signup failed: ' . $error, 'error', 'frontend/index.php');
    exit;
}

$stmt->close();
$conn->close();
?>