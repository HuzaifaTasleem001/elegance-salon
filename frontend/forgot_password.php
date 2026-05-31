<?php
// ============================================================
// FILE: source code/frontend/forgot_password.php
// THREE STEPS: 1=Email, 2=OTP, 3=New Password
// ============================================================
session_start();

$step = $_GET['step'] ?? '1';
$err  = $_GET['err']  ?? '';
$msg  = $_GET['msg']  ?? '';

// For Step 2/3, email must be in session
if (($step === '2' || $step === '3') && empty($_SESSION['fp_email'])) {
    header('Location: forgot_password.php?step=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
    <title>Forgot Password — Elegance Salon</title>
    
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

        /* Steps Bar - Simple 1 2 3 */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            gap: 12px;
        }
        .step-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f0e6d8;
            color: #b8aa98;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .step-dot.active {
            background: #c69a5a;
            color: #fff;
            box-shadow: 0 4px 12px rgba(198,154,90,0.3);
        }
        .step-dot.done {
            background: #28a745;
            color: #fff;
        }
        .step-line {
            width: 50px;
            height: 3px;
            background: #efe5d8;
            border-radius: 3px;
            transition: all 0.3s ease;
        }
        .step-line.done {
            background: #28a745;
        }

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

        /* Alerts */
        .alert-s, .alert-e {
            border-radius: 16px; padding: 12px 16px; margin-bottom: 20px;
            font-size: 0.8rem; text-align: left; display: flex; align-items: center; gap: 10px;
        }
        .alert-s { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-e { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }

        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; color: #2c2418; font-weight: 600; font-size: 0.8rem; margin-bottom: 8px; letter-spacing: 0.3px; }
        
        .iw { position: relative; }
        .iw .ic {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%); color: #c69a5a; font-size: 1rem; pointer-events: none;
        }
        .iw .eye {
            position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
            color: #b8aa98; cursor: pointer; background: none; border: none; padding: 0;
            transition: color 0.3s ease;
        }
        .iw .eye:hover { color: #c69a5a; }
        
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
        
        .otp-input { letter-spacing: 8px; font-size: 1.5rem!important; font-weight: 700; text-align: center; padding-left: 16px!important; }
        
        /* Password Strength */
        .str-bar { height: 4px; border-radius: 4px; background: #efe5d8; margin-top: 8px; overflow: hidden; }
        .str-fill { height: 100%; width: 0; transition: width 0.4s ease, background 0.4s ease; border-radius: 4px; }
        .str-text { font-size: 0.7rem; color: #b8aa98; margin-top: 6px; text-align: right; font-weight: 500; }
        
        .btn-main {
            width: 100%; padding: 13px; background: linear-gradient(135deg, #c69a5a 0%, #b08040 100%);
            border: none; border-radius: 20px; color: white;
            font-size: 0.9rem; font-weight: 700; cursor: pointer;
            transition: all 0.3s ease; margin-top: 8px;
            font-family: 'Inter', sans-serif; letter-spacing: 0.5px;
            box-shadow: 0 6px 20px rgba(198,154,90,0.25);
        }
        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(198,154,90,0.35);
            background: linear-gradient(135deg, #d4a86a 0%, #c69a5a 100%);
        }
        .btn-main:active { transform: translateY(0); }
        
        .divider { border: none; border-top: 1px solid #efe5d8; margin: 22px 0; }
        .back-link { 
            display: inline-flex; align-items: center; gap: 8px; 
            color: #b8aa98; font-size: 0.8rem; text-decoration: none; 
            font-weight: 500; transition: all 0.2s ease;
        }
        .back-link:hover { color: #c69a5a; }
        
        .email-badge {
            background: rgba(255,248,225,0.95); border: 1px solid #c69a5a; border-radius: 50px;
            padding: 8px 18px; font-size: 0.8rem; color: #7a5a2a; font-weight: 600;
            display: inline-block; margin-bottom: 20px; width: 100%; text-align: center;
        }
        .resend { font-size: 0.75rem; color: #b8aa98; margin-top: 16px; display: block; text-align: center; }
        .resend a { color: #c69a5a; text-decoration: none; font-weight: 600; }
        .resend a:hover { text-decoration: underline; }

        /* Success Animation */
        @keyframes shrink { from { width: 100%; } to { width: 0%; } }

        /* Responsive */
        @media (max-width: 480px) {
            .container { padding: 4px; }
            .card { padding: 24px 20px; margin: 10px; }
            .logo-name { font-size: 1.4rem; }
            h2 { font-size: 1.3rem; }
            .step-dot { width: 30px; height: 30px; font-size: 12px; }
            .step-line { width: 35px; }
            input { padding: 11px 14px 11px 42px; font-size: 0.85rem; }
            .btn-main { padding: 11px; font-size: 0.85rem; }
        }

        @media (max-height: 600px) and (orientation: landscape) {
            .container { padding: 4px; }
            .card { padding: 16px 20px; }
            .logo-area { margin-bottom: 12px; }
            .steps { margin-bottom: 16px; }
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

        <!-- Steps 1 2 3 -->
        <div class="steps">
            <div class="step-dot <?= ($step==='1') ? 'active' : 'done' ?>">1</div>
            <div class="step-line <?= ($step!=='1') ? 'done' : '' ?>"></div>
            <div class="step-dot <?= ($step==='2') ? 'active' : (($step==='3'||$step==='done') ? 'done' : '') ?>">2</div>
            <div class="step-line <?= ($step==='3'||$step==='done') ? 'done' : '' ?>"></div>
            <div class="step-dot <?= ($step==='3') ? 'active' : (($step==='done') ? 'done' : '') ?>">3</div>
        </div>

        <?php if ($step === '1'): ?>
        <!-- STEP 1: Email -->
            <h2>Forgot Password?</h2>
            <p class="desc">Enter your registered email address — we'll send you an OTP</p>

            <?php if ($err === 'notfound'): ?>
                <div class="alert-e"><i class="fas fa-times-circle"></i> This email is not registered.</div>
            <?php elseif ($err === 'mailfail'): ?>
                <div class="alert-e"><i class="fas fa-times-circle"></i> Could not send email. Please try again.</div>
            <?php endif; ?>

            <form action="../forgot_process.php" method="POST">
                <div class="form-group">
                    <label>Registered Email Address</label>
                    <div class="iw">
                        <i class="fas fa-envelope ic"></i>
                        <input type="email" name="email" placeholder="your@email.com" required autofocus>
                    </div>
                </div>
                <button type="submit" class="btn-main">
                    <i class="fas fa-paper-plane"></i> &nbsp; Send OTP
                </button>
            </form>
            <hr class="divider">
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>

        <?php elseif ($step === '2'): ?>
        <!-- STEP 2: OTP -->
            <h2>Enter OTP</h2>
            <p class="desc">Check your email for the 6-digit verification code</p>

            <div class="email-badge">
                <i class="fas fa-envelope"></i> &nbsp;<?= htmlspecialchars($_SESSION['fp_email']) ?>
            </div>

            <?php if ($msg === 'resent'): ?>
                <div class="alert-s"><i class="fas fa-check-circle"></i> New OTP has been sent!</div>
            <?php elseif ($err === 'wrong'): ?>
                <div class="alert-e"><i class="fas fa-times-circle"></i> Invalid OTP or OTP has expired.</div>
            <?php endif; ?>

            <form action="../verify_otp_forgot.php" method="POST">
                <div class="form-group">
                    <label>6-Digit OTP Code</label>
                    <div class="iw">
                        <i class="fas fa-shield-alt ic"></i>
                        <input type="text" name="otp" class="otp-input"
                               placeholder="_ _ _ _ _ _" maxlength="6" required autocomplete="off" autofocus>
                    </div>
                </div>
                <button type="submit" class="btn-main">
                    <i class="fas fa-check"></i> &nbsp; Verify OTP
                </button>
            </form>

            <span class="resend">
                Didn't receive OTP? &nbsp;
                <a href="../resend_otp_forgot.php">Resend</a>
            </span>
            <hr class="divider">
            <a href="forgot_password.php?step=1" class="back-link"><i class="fas fa-arrow-left"></i> Change Email</a>

        <?php elseif ($step === '3'): ?>
        <!-- STEP 3: New Password -->
            <h2>Set New Password</h2>
            <p class="desc">OTP verified ✅ Create a strong new password</p>

            <?php if ($err === 'mismatch'): ?>
                <div class="alert-e"><i class="fas fa-times-circle"></i> Passwords do not match.</div>
            <?php elseif ($err === 'short'): ?>
                <div class="alert-e"><i class="fas fa-times-circle"></i> Password must be at least 6 characters.</div>
            <?php endif; ?>

            <form action="../reset_process.php" method="POST">
                <div class="form-group">
                    <label>New Password</label>
                    <div class="iw">
                        <i class="fas fa-lock ic"></i>
                        <input type="password" name="password" id="np" placeholder="••••••••" required minlength="6">
                        <button type="button" class="eye" onclick="togglePassword('np',this)"><i class="fas fa-eye"></i></button>
                    </div>
                    <div class="str-bar"><div class="str-fill" id="sf"></div></div>
                    <div class="str-text" id="st">Strength: —</div>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="iw">
                        <i class="fas fa-lock ic"></i>
                        <input type="password" name="confirm" id="cp" placeholder="••••••••" required minlength="6">
                        <button type="button" class="eye" onclick="togglePassword('cp',this)"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn-main">
                    <i class="fas fa-check-circle"></i> &nbsp; Update Password
                </button>
            </form>
            <hr class="divider">
            <a href="forgot_password.php?step=1" class="back-link"><i class="fas fa-arrow-left"></i> Start Over</a>

        <?php elseif ($step === 'done'): ?>
        <!-- SUCCESS -->
            <div style="padding: 20px 0; text-align: center;">
                <div style="font-size: 60px; margin-bottom: 16px;">🎉</div>
                <h2>Password Changed!</h2>
                <p class="desc" style="margin-bottom: 25px;">Your password has been successfully updated. You can now login with your new password.</p>
                <div style="background: #efe5d8; height: 4px; border-radius: 4px; margin-bottom: 24px; overflow: hidden;">
                    <div style="height: 100%; background: #28a745; animation: shrink 4s linear forwards;"></div>
                </div>
                <a href="index.php" class="btn-main" style="display: inline-block; text-decoration: none; width: auto; padding: 13px 35px;">
                    <i class="fas fa-sign-in-alt"></i> &nbsp; Login Now
                </a>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 4000);
            </script>
        <?php endif; ?>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const inp = document.getElementById(id);
    const ic = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        ic.classList.remove('fa-eye');
        ic.classList.add('fa-eye-slash');
    } else {
        inp.type = 'password';
        ic.classList.remove('fa-eye-slash');
        ic.classList.add('fa-eye');
    }
}

// Password Strength Meter
const np = document.getElementById('np');
if (np) {
    np.addEventListener('input', function() {
        const v = this.value;
        const sf = document.getElementById('sf');
        const st = document.getElementById('st');
        let s = 0;
        if (v.length >= 6) s++;
        if (v.length >= 10) s++;
        if (/[A-Z]/.test(v)) s++;
        if (/[0-9]/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v)) s++;
        
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
        const colors = ['', '#dc3545', '#fd7e14', '#ffc107', '#28a745', '#20c997'];
        const widths = ['0%', '20%', '40%', '60%', '80%', '100%'];
        
        sf.style.width = widths[s] || '0%';
        sf.style.background = colors[s] || '#efe5d8';
        st.textContent = 'Strength: ' + (labels[s] || '—');
        st.style.color = colors[s] || '#b8aa98';
    });
}

// SweetAlert for auto messages
<?php if ($err === 'notfound'): ?>
Swal.fire({ icon: 'error', title: 'Email Not Found', text: 'This email is not registered in our system.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php elseif ($err === 'mailfail'): ?>
Swal.fire({ icon: 'error', title: 'Email Failed', text: 'Could not send OTP. Please try again.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php elseif ($msg === 'resent'): ?>
Swal.fire({ icon: 'success', title: 'OTP Resent', text: 'A new OTP has been sent to your email.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php elseif ($err === 'wrong'): ?>
Swal.fire({ icon: 'error', title: 'Invalid OTP', text: 'The OTP you entered is incorrect or has expired.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php elseif ($err === 'mismatch'): ?>
Swal.fire({ icon: 'error', title: 'Password Mismatch', text: 'Passwords do not match. Please try again.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php elseif ($err === 'short'): ?>
Swal.fire({ icon: 'error', title: 'Password Too Short', text: 'Password must be at least 6 characters long.', confirmButtonColor: '#c69a5a', timer: 3000 });
<?php endif; ?>
</script>

</body>
</html>