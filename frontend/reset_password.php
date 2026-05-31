<?php
// ============================================================
// FILE: source code/frontend/reset_password.php
// THIS FILE: Opens after clicking link in email
//            User sets new password here
// ============================================================
session_start();
include '../db_connect.php';

$token = trim($_GET['token'] ?? '');
$email = urldecode($_GET['email'] ?? '');
$err   = $_GET['err'] ?? '';

// ─── Check if token is valid ───
$valid = false;
if (!empty($token) && !empty($email)) {
    $stmt = $conn->prepare("SELECT id FROM password_resets WHERE email = ? AND token = ? AND used = 0 AND expires_at > NOW()");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $stmt->store_result();
    $valid = ($stmt->num_rows > 0);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
    <title>Reset Password — Elegance Salon</title>
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        body {
            background: #000000;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Background Image */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.pexels.com/photos/3993449/pexels-photo-3993449.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 0;
        }

        /* Dark Overlay for text readability */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(ellipse at 70% 40%, rgba(0,0,0,0.55), rgba(0,0,0,0.7));
            z-index: 0;
            pointer-events: none;
        }

        .container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 480px;
            padding: 36px 32px;
            animation: fadeUp 0.5s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo Area */
        .logo-area { text-align: center; margin-bottom: 24px; }
        .logo-name { 
            font-size: 1.8rem; 
            font-weight: 800; 
            background: linear-gradient(135deg, #c69a5a 0%, #e0b85c 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 2px;
        }
        .logo-sub { color: #8b7a66; font-size: 0.75rem; margin-top: 6px; letter-spacing: 1px; }

        h2 { 
            font-size: 1.7rem; 
            font-weight: 800; 
            color: #2c2418; 
            margin-bottom: 10px; 
            text-align: center;
            letter-spacing: -0.5px;
        }
        .desc { 
            color: #8b7a66; 
            font-size: 0.85rem; 
            line-height: 1.6; 
            margin-bottom: 28px; 
            text-align: center;
            font-weight: 500;
        }

        /* Alert Error */
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; color: #2c2418; font-weight: 600; font-size: 0.8rem; margin-bottom: 8px; letter-spacing: 0.3px; }
        
        .input-wrap { position: relative; }
        .input-wrap i:first-child {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%); color: #c69a5a; font-size: 1rem; pointer-events: none;
        }
        .input-wrap .eye-icon {
            position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
            color: #b8aa98; cursor: pointer; background: none; border: none; padding: 0;
            transition: color 0.3s ease;
            left: auto;
        }
        .input-wrap .eye-icon:hover { color: #c69a5a; }
        
        input {
            width: 100%; padding: 13px 16px 13px 46px;
            border: 2px solid #efe5d8; border-radius: 20px;
            font-size: 0.9rem; transition: all 0.3s ease; 
            font-family: 'Inter', sans-serif; background: #ffffff;
            color: #2c2418; font-weight: 500;
        }
        input:focus {
            border-color: #c69a5a;
            box-shadow: 0 0 0 4px rgba(198,154,90,0.12);
            outline: none;
            transform: translateY(-2px);
        }
        input::placeholder { color: #b8aa98; font-weight: 400; }

        /* Password strength bar */
        .strength-bar { height: 4px; border-radius: 4px; background: #efe5d8; margin-top: 8px; overflow: hidden; }
        .strength-fill { height: 100%; width: 0; transition: width 0.4s, background 0.4s; border-radius: 4px; }
        .strength-text { font-size: 0.7rem; color: #b8aa98; margin-top: 6px; text-align: right; font-weight: 500; }

        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #c69a5a 0%, #b08040 100%);
            border: none;
            border-radius: 20px;
            color: white;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 20px rgba(198,154,90,0.25);
        }
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(198,154,90,0.35);
            background: linear-gradient(135deg, #d4a86a 0%, #c69a5a 100%);
        }
        button:active { transform: translateY(0); }

        /* Expired state */
        .expired-box { padding: 10px 0; text-align: center; }
        .expired-box p { color: #8b7a66; font-size: 0.85rem; line-height: 1.7; margin-bottom: 25px; }
        .btn-outline {
            display: inline-block;
            padding: 12px 28px;
            border: 2px solid #c69a5a;
            color: #c69a5a;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            background: transparent;
        }
        .btn-outline:hover { background: #c69a5a; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(198,154,90,0.25); }

        /* Responsive */
        @media (max-width: 480px) {
            .container { padding: 4px; }
            .card { padding: 24px 20px; margin: 10px; }
            .logo-name { font-size: 1.4rem; }
            h2 { font-size: 1.3rem; }
            input { padding: 11px 14px 11px 42px; font-size: 0.85rem; }
            button { padding: 11px; font-size: 0.85rem; }
        }

        @media (max-height: 600px) and (orientation: landscape) {
            .container { padding: 4px; }
            .card { padding: 16px 20px; }
            .logo-area { margin-bottom: 12px; }
            .desc { margin-bottom: 16px; }
            .form-group { margin-bottom: 12px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="logo-area">
            <div class="logo-name">ELEGANCE SALON</div>
            <div class="logo-sub">Premium Beauty Experience</div>
        </div>

        <?php if (!$valid): ?>
            <!-- ─── Token invalid or expired ─── -->
            <h2>🔗 Link Expired</h2>
            <div class="expired-box">
                <p>
                    This password reset link has expired or has already been used.<br><br>
                    Please request a new one — it's completely free! 😊
                </p>
                <a href="forgot_password.php" class="btn-outline">
                    <i class="fas fa-redo"></i> &nbsp; Request Again
                </a>
            </div>

        <?php else: ?>
            <!-- ─── Valid token — new password form ─── -->
            <h2>Set New Password</h2>
            <p class="desc">Choose a strong new password for your account</p>

            <?php if ($err === 'mismatch'): ?>
                <div class="alert-error">
                    <i class="fas fa-times-circle"></i>
                    Passwords do not match. Please try again.
                </div>
            <?php elseif ($err === 'short'): ?>
                <div class="alert-error">
                    <i class="fas fa-times-circle"></i>
                    Password must be at least 6 characters long.
                </div>
            <?php endif; ?>

            <form action="../reset_process.php" method="POST">
                <!-- Hidden fields — required for security -->
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> &nbsp; New Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="newPass" placeholder="••••••••" required minlength="6">
                        <i class="fas fa-eye eye-icon" onclick="togglePass('newPass', this)"></i>
                    </div>
                    <!-- Password strength indicator -->
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <div class="strength-text" id="strengthText">Strength: —</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> &nbsp; Confirm Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="confirm" id="confirmPass" placeholder="••••••••" required minlength="6">
                        <i class="fas fa-eye eye-icon" onclick="togglePass('confirmPass', this)"></i>
                    </div>
                </div>

                <button type="submit">
                    <i class="fas fa-check-circle"></i> &nbsp; Update Password
                </button>
            </form>

        <?php endif; ?>
    </div>
</div>

<script>
    // Show/Hide password toggle
    function togglePass(id, icon) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Password strength checker
    const passInput = document.getElementById('newPass');
    if (passInput) {
        passInput.addEventListener('input', function() {
            const val = this.value;
            const fill = document.getElementById('strengthFill');
            const text = document.getElementById('strengthText');
            let score = 0;
            if (val.length >= 6)  score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
            const colors = ['', '#dc3545', '#fd7e14', '#ffc107', '#28a745', '#20c997'];
            const widths = ['0%', '20%', '40%', '60%', '80%', '100%'];

            fill.style.width = widths[score] || '0%';
            fill.style.background = colors[score] || '#efe5d8';
            text.textContent = 'Strength: ' + (levels[score] || '—');
            text.style.color = colors[score] || '#b8aa98';
        });
    }

    // SweetAlert for error messages
    <?php if ($err === 'mismatch'): ?>
    Swal.fire({ icon: 'error', title: 'Password Mismatch', text: 'Passwords do not match. Please try again.', confirmButtonColor: '#c69a5a', timer: 3000 });
    <?php elseif ($err === 'short'): ?>
    Swal.fire({ icon: 'error', title: 'Password Too Short', text: 'Password must be at least 6 characters long.', confirmButtonColor: '#c69a5a', timer: 3000 });
    <?php endif; ?>
</script>

</body>
</html>