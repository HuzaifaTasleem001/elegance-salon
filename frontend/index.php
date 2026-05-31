<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
    <title>Elegance Salon - Login / Signup</title>

    <!-- SweetAlert2 CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome for Icons -->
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

        .container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
        }

        .card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-wrap: wrap;
            width: 100%;
            height: 100%;
            max-width: 1400px;
        }

        /* Left Side - Premium Forms */
        .forms-side {
            flex: 1;
            padding: 28px;
            background: linear-gradient(135deg, #ffffff 0%, #fefaf5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 280px;
            overflow-y: auto;
        }

        .forms-side::-webkit-scrollbar {
            width: 4px;
        }

        .forms-side::-webkit-scrollbar-track {
            background: #f0e6d8;
            border-radius: 10px;
        }

        .forms-side::-webkit-scrollbar-thumb {
            background: #c69a5a;
            border-radius: 10px;
        }

        .form-container {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .form {
            display: none;
            animation: fadeInUp 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .form.active {
            display: block;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form h2 {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2c2418 0%, #5c4a34 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .form .subtitle {
            color: #8b7a66;
            margin-bottom: 28px;
            font-size: 0.85rem;
            font-weight: 500;
            border-left: 3px solid #c69a5a;
            padding-left: 12px;
        }

        .input-group {
            margin-bottom: 18px;
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #c69a5a;
            font-size: 1rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .input-group input {
            width: 100%;
            padding: 13px 18px 13px 48px;
            border: 2px solid #efe5d8;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            outline: none;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #2c2418;
            font-weight: 500;
        }

        .input-group input:focus {
            border-color: #c69a5a;
            box-shadow: 0 0 0 4px rgba(198, 154, 90, 0.12);
            transform: translateY(-2px);
        }

        .input-group input:focus + i {
            color: #c69a5a;
            transform: translateY(-50%) scale(1.1);
        }

        .input-group input::placeholder {
            color: #b8aa98;
            font-weight: 400;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #c69a5a 0%, #b08040 100%);
            border: none;
            border-radius: 20px;
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 20px rgba(198, 154, 90, 0.25);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(198, 154, 90, 0.35);
            background: linear-gradient(135deg, #d4a86a 0%, #c69a5a 100%);
        }

        .btn:active {
            transform: translateY(0);
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 0.72rem;
            color: #c69a5a;
            text-decoration: none;
            margin: 10px 0 18px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .forgot-link:hover {
            color: #9e6f38;
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, #efe5d8, #c69a5a, #efe5d8);
        }

        .divider span {
            color: #b8aa98;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 11px;
            background: white;
            border: 2px solid #efe5d8;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a4a38;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .google-btn:hover {
            border-color: #c69a5a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(198, 154, 90, 0.12);
            background: #fffdf9;
        }

        .google-btn img {
            width: 18px;
            height: 18px;
        }

        .toggle-text {
            text-align: center;
            margin-top: 22px;
            color: #8b7a66;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .toggle-link {
            color: #c69a5a;
            cursor: pointer;
            font-weight: 800;
            margin-left: 6px;
            transition: all 0.2s ease;
        }

        .toggle-link:hover {
            color: #9e6f38;
            text-decoration: underline;
        }

        /* Right Side - Image Slider (Same as before) */
        .slider-side {
            flex: 1;
            position: relative;
            background: #000;
            min-width: 280px;
            overflow: hidden;
        }

        .slider-container {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.7s ease-in-out;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .slide.active {
            opacity: 1;
        }

        .slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0,0,0,0.55), rgba(0,0,0,0.35));
        }

        .slide-content {
            position: absolute;
            bottom: 12%;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            z-index: 10;
            padding: 16px;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-content h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 6px;
            text-shadow: 2px 2px 12px rgba(0,0,0,0.5);
            letter-spacing: -0.3px;
        }

        .slide-content p {
            font-size: 0.85rem;
            opacity: 0.92;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
            font-weight: 500;
        }

        .slider-dots {
            position: absolute;
            bottom: 5%;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 10;
        }

        .dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            margin: 0 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            background: #c69a5a;
            width: 24px;
            border-radius: 10px;
        }

        /* Logo Styling */
        .slider-logo {
            position: absolute;
            top: 6%;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 10;
        }

        .slider-logo span {
            background: rgba(0,0,0,0.5);
            padding: 10px 24px;
            border-radius: 60px;
            display: inline-block;
            backdrop-filter: blur(8px);
            font-size: 1.3rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
        }

        /* Responsive - Same as before */
        @media (max-width: 900px) {
            .container { padding: 6px; }
            .forms-side { padding: 20px; }
            .form h2 { font-size: 1.7rem; }
        }

        @media (max-width: 768px) {
            .container { padding: 4px; }
            .card { flex-direction: column; border-radius: 24px; }
            .slider-side { min-height: 210px; order: -1; }
            .forms-side { padding: 18px; }
            .form h2 { font-size: 1.5rem; text-align: center; }
            .subtitle { text-align: center; border-left: none; padding-left: 0; }
            .form-container { max-width: 100%; }
            .slide-content h3 { font-size: 1.1rem; }
            .slide-content p { font-size: 0.7rem; }
            .slider-logo span { font-size: 1rem; padding: 6px 16px; letter-spacing: 2px; }
        }

        @media (max-width: 480px) {
            .forms-side { padding: 14px; }
            .form h2 { font-size: 1.3rem; }
            .input-group input { padding: 10px 14px 10px 44px; font-size: 0.8rem; }
            .btn { padding: 10px; font-size: 0.85rem; }
            .google-btn { padding: 8px; font-size: 0.75rem; }
            .slider-logo span { font-size: 0.85rem; padding: 4px 12px; }
            .slide-content h3 { font-size: 0.9rem; }
        }

        @media (max-width: 380px) {
            .forms-side { padding: 10px; }
            .form h2 { font-size: 1.1rem; }
            .input-group input { padding: 8px 10px 8px 40px; font-size: 0.7rem; }
        }

        @media (max-height: 600px) and (orientation: landscape) {
            .forms-side { padding: 10px; }
            .form h2 { font-size: 1.1rem; margin-bottom: 4px; }
            .subtitle { margin-bottom: 12px; font-size: 0.65rem; }
            .input-group { margin-bottom: 8px; }
            .input-group input { padding: 7px 10px 7px 38px; font-size: 0.7rem; }
            .btn { padding: 7px; font-size: 0.7rem; }
            .slider-side { min-height: 180px; }
            .slide-content h3 { font-size: 0.85rem; }
            .slider-logo span { font-size: 0.7rem; padding: 3px 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Left Side - Premium Forms -->
            <div class="forms-side">
                <div class="form-container">
                    <!-- Sign In Form -->
                    <div class="form active" id="signinForm">
                        <h2>Welcome Back</h2>
                        <p class="subtitle">Login to continue your beauty journey</p>

                        <form action="../login_process.php" method="POST" onsubmit="return validateLoginForm(this)">
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="loginEmail" placeholder="Email Address" required>
                            </div>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="loginPassword" placeholder="Password" required>
                            </div>
                            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                            <button type="submit" class="btn">Login</button>
                        </form>

                        <div class="divider">
                            <span>or continue with</span>
                        </div>
                        <a href="../google_oauth.php" class="google-btn">
                            <img src="https://www.google.com/favicon.ico" alt="Google">
                            Sign in with Google
                        </a>

                        <div class="toggle-text">
                            Don't have an account?
                            <span class="toggle-link" onclick="toggleForm()">Sign up here</span>
                        </div>
                    </div>

                    <!-- Sign Up Form -->
                    <div class="form" id="signupForm">
                        <h2>Create Account</h2>
                        <p class="subtitle">Join us and get exclusive offers</p>

                        <form action="../signup_process.php" method="POST" onsubmit="return validateSignupForm(this)">
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" id="signupName" placeholder="Full Name" required>
                            </div>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="signupEmail" placeholder="Email Address" required>
                            </div>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="signupPassword" placeholder="Password" required>
                            </div>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="confirm_password" id="signupConfirmPassword" placeholder="Confirm Password" required>
                            </div>
                            <button type="submit" class="btn">Sign Up</button>
                        </form>

                        <div class="divider">
                            <span>or sign up with</span>
                        </div>
                        <a href="../google_oauth.php" class="google-btn">
                            <img src="https://www.google.com/favicon.ico" alt="Google">
                            Sign up with Google
                        </a>

                        <div class="toggle-text">
                            Already have an account?
                            <span class="toggle-link" onclick="toggleForm()">Login here</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Image Slider -->
            <div class="slider-side">
                <div class="slider-logo">
                    <span>ELEGANCE SALON</span>
                </div>
                <div class="slider-container">
                    <div class="slide active" style="background-image: url('https://images.pexels.com/photos/3993449/pexels-photo-3993449.jpeg?auto=compress&cs=tinysrgb&w=600');">
                        <div class="slide-content">
                            <h3>Luxury Hair Styling</h3>
                            <p>Expert stylists for your perfect look</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://t3.ftcdn.net/jpg/02/39/85/78/360_F_239857823_0q7guyPlgzPqVMXQatVFDhPlvzUuoBHf.jpg');">
                        <div class="slide-content">
                            <h3>Premium Hair Care</h3>
                            <p>Best products for healthy hair</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://i.pinimg.com/736x/f1/3a/c2/f13ac29522ae45d1f1f0ab941f511e34.jpg');">
                        <div class="slide-content">
                            <h3>Relaxing Spa Therapy</h3>
                            <p>Rejuvenate your mind and body</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://cdn.prod.website-files.com/68262ff83d0ac8ff6e885197/68b0aafb60c143f5009984b2_SANDY%20SPRINGS%202%20(1).webp');">
                        <div class="slide-content">
                            <h3>Professional Makeup</h3>
                            <p>For every special occasion</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://naomisheadmasters.com/wp-content/uploads/2023/10/Top-10-Salons-In-India.jpg');">
                        <div class="slide-content">
                            <h3>Beautiful Nail Art</h3>
                            <p>Creative designs for your nails</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://cdn.prod.website-files.com/68887406af687ad584406429/689091ab55a360a548a68c13_woman-washing-head-hairsalon.jpg');">
                        <div class="slide-content">
                            <h3>Complete Bridal Package</h3>
                            <p>Make your wedding day special</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://as1.ftcdn.net/v2/jpg/01/92/98/42/1000_F_192984281_jF619bZ4SwP0IgyCT5nPnQrpYi6dXQt7.jpg');">
                        <div class="slide-content">
                            <h3>Head Massage</h3>
                            <p>Relax with our expert therapists</p>
                        </div>
                    </div>
                    <div class="slide" style="background-image: url('https://images.pexels.com/photos/3992872/pexels-photo-3992872.jpeg?auto=compress&cs=tinysrgb&w=600');">
                        <div class="slide-content">
                            <h3>Skin Care Treatment</h3>
                            <p>Glowing skin with natural products</p>
                        </div>
                    </div>
                </div>
                <div class="slider-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                    <span class="dot" data-slide="3"></span>
                    <span class="dot" data-slide="4"></span>
                    <span class="dot" data-slide="5"></span>
                    <span class="dot" data-slide="6"></span>
                    <span class="dot" data-slide="7"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle between Sign In and Sign Up forms
        function toggleForm() {
            const signinForm = document.getElementById('signinForm');
            const signupForm = document.getElementById('signupForm');
            
            signinForm.classList.toggle('active');
            signupForm.classList.toggle('active');
        }

        // Image Slider Functionality - 2 seconds interval
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        
        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (dots[i]) dots[i].classList.remove('active');
            });
            slides[index].classList.add('active');
            if (dots[index]) dots[index].classList.add('active');
            currentSlide = index;
        }
        
        function nextSlide() {
            let next = currentSlide + 1;
            if (next >= slides.length) next = 0;
            showSlide(next);
        }
        
        if (dots.length > 0) {
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => showSlide(index));
            });
        }
        
        // Auto slide every 2 seconds
        let slideInterval = setInterval(nextSlide, 2000);
        
        // Pause on hover
        const sliderSide = document.querySelector('.slider-side');
        if (sliderSide) {
            sliderSide.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });
            sliderSide.addEventListener('mouseleave', () => {
                slideInterval = setInterval(nextSlide, 2000);
            });
        }

        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.get('signup') === 'true') {
                document.getElementById('signinForm').classList.remove('active');
                document.getElementById('signupForm').classList.add('active');
            }

            if (urlParams.get('error') === 'invalid_credentials') {
                Swal.fire({ icon: 'error', title: 'Login Failed', text: 'Invalid email or password. Please try again.', confirmButtonColor: '#c69a5a', timer: 3000, timerProgressBar: true });
            } else if (urlParams.get('error') === 'email_exists') {
                Swal.fire({ icon: 'error', title: 'Email Already Exists', text: 'This email is already registered. Please login or use a different email.', confirmButtonColor: '#c69a5a', timer: 3000, timerProgressBar: true });
            } else if (urlParams.get('success') === 'account_created') {
                Swal.fire({ icon: 'success', title: 'Account Created!', text: 'Your account has been created successfully. Please login.', confirmButtonColor: '#c69a5a', timer: 3000, timerProgressBar: true }).then(() => {
                    toggleForm();
                });
            } else if (urlParams.get('error') === 'google_cancelled') {
                Swal.fire({ icon: 'info', title: 'Google Login Cancelled', text: 'You cancelled Google login. Please try again.', confirmButtonColor: '#c69a5a', timer: 3000, timerProgressBar: true });
            }
        };

        function validateSignupForm(form) {
            const name = document.getElementById('signupName').value.trim();
            const email = document.getElementById('signupEmail').value.trim();
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('signupConfirmPassword').value;

            if (name.length < 2) {
                Swal.fire({ icon: 'warning', title: 'Invalid Name', text: 'Please enter your full name (minimum 2 characters).', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.fire({ icon: 'warning', title: 'Invalid Email', text: 'Please enter a valid email address.', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            if (password.length < 6) {
                Swal.fire({ icon: 'warning', title: 'Password Too Short', text: 'Password must be at least 6 characters.', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            if (password !== confirmPassword) {
                Swal.fire({ icon: 'error', title: 'Password Mismatch', text: 'Passwords do not match. Please check and try again.', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            return true;
        }

        function validateLoginForm(form) {
            const email = document.getElementById('loginEmail').value.trim();
            const password = document.getElementById('loginPassword').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailRegex.test(email)) {
                Swal.fire({ icon: 'warning', title: 'Invalid Email', text: 'Please enter a valid email address.', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            if (password.length < 1) {
                Swal.fire({ icon: 'warning', title: 'Password Required', text: 'Please enter your password.', confirmButtonColor: '#c69a5a', timer: 3000 });
                return false;
            }
            return true;
        }
    </script>
</body>
</html>