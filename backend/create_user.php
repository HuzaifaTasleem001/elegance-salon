<?php
include '../auth_admin.php';
include '../db_connect.php';
include 'header.php';

$id = $_GET['id'] ?? null;
$name = $email = $role = '';

if ($id) {
    $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($name, $email, $role);
    $stmt->fetch();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Edit' : 'Create'; ?> User - Admin Panel</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/themify-icons/0.1.2/css/themify-icons.css">
    
    <style>
        /* ===== THEME VARIABLES ===== */
        :root {
            --primary: #96672b;
            --primary-dark: #7a4f1f;
            --primary-light: #b58b5c;
            --primary-soft: #f5efe8;
            --primary-gradient: linear-gradient(135deg, #96672b, #b58b5c);
            --secondary: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --dark: #2c3e50;
            --gray: #7f8c8d;
            --gray-light: #ecf0f1;
            --white: #ffffff;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --shadow-hover: 0 15px 30px rgba(150, 103, 43, 0.15);
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
        }

        /* ===== GLOBAL STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: var(--dark);
            line-height: 1.4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        /* ===== MAIN CONTAINER - ULTRA COMPACT ===== */
        .user-form-container {
            width: 100%;
            max-width: 320px; /* Reduced from 400px */
            margin: 0 auto;
            animation: slideUp 0.5s ease;
        }

        /* ===== FORM CARD - TIGHT ===== */
        .form-card {
            background: var(--white);
            border-radius: var(--radius-md); /* Smaller radius */
            box-shadow: var(--shadow-md);
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(150, 103, 43, 0.1);
        }

        /* Card Header - Mini */
        .form-header {
            background: var(--primary-gradient);
            padding: 12px; /* Reduced from 20px */
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .form-header h2 {
            color: var(--white);
            font-size: 18px; /* Reduced from 22px */
            font-weight: 700;
            margin-bottom: 2px; /* Reduced */
            position: relative;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-header p {
            color: rgba(255,255,255,0.9);
            font-size: 11px; /* Reduced */
            position: relative;
        }

        .form-header i {
            font-size: 30px; /* Reduced from 40px */
            color: rgba(255,255,255,0.2);
            position: absolute;
            bottom: -5px;
            right: -5px;
            transform: rotate(-10deg);
        }

        /* Card Body - Minimal */
        .form-body {
            padding: 15px; /* Reduced from 25px */
        }

        /* ===== FORM ELEMENTS - SUPER COMPACT ===== */
        .form-group {
            margin-bottom: 10px; /* Reduced from 18px */
            position: relative;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 11px; /* Reduced */
            color: var(--dark);
            margin-bottom: 2px; /* Reduced */
            letter-spacing: 0.2px;
        }

        .form-group label i {
            color: var(--primary);
            margin-right: 4px;
            font-size: 11px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 8px; /* Reduced */
            color: var(--gray);
            font-size: 12px; /* Reduced */
            transition: all 0.3s ease;
            z-index: 1;
        }

        .form-control {
            width: 100%;
            padding: 8px 10px 8px 30px; /* Reduced drastically */
            border: 1.5px solid var(--gray-light); /* Thinner border */
            border-radius: var(--radius-sm); /* Smaller radius */
            font-size: 12px; /* Reduced */
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: var(--white);
            color: var(--dark);
            height: 32px; /* Fixed height */
        }

        /* Select specific styling - compact */
        select.form-control {
            padding: 8px 10px 8px 30px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2396672b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px;
        }

        .form-control:hover {
            border-color: var(--primary-light);
            background: var(--primary-soft);
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 2px rgba(150, 103, 43, 0.1);
            background: var(--white);
        }

        .form-control:focus + .input-icon {
            color: var(--primary);
            transform: scale(1.1);
        }

        /* Password hint - ultra compact */
        .password-hint {
            font-size: 10px; /* Smaller */
            color: var(--gray);
            margin-top: 2px; /* Minimal */
            padding-left: 30px; /* Match input */
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .password-hint i {
            color: var(--primary);
            font-size: 10px;
        }

        /* ===== BUTTONS - TINY ===== */
        .form-actions {
            margin-top: 15px; /* Reduced */
        }

        .btn-submit {
            width: 100%;
            padding: 8px 12px; /* Compact */
            background: var(--primary-gradient);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 12px; /* Smaller */
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            box-shadow: var(--shadow-sm);
            height: 34px; /* Fixed height */
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-submit:hover::before {
            width: 200px;
            height: 200px;
        }

        .btn-submit i {
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .btn-submit:hover i {
            transform: translateX(3px) rotate(360deg);
        }

        /* ===== BACK LINK - MINIMAL ===== */
        .back-link {
            text-align: center;
            margin-top: 12px; /* Reduced */
            padding-top: 8px; /* Reduced */
            border-top: 1px solid var(--primary-soft); /* Thinner border */
        }

        .back-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 11px; /* Smaller */
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
            padding: 6px 12px; /* Compact */
            border-radius: 50px;
            background: var(--primary-soft);
        }

        .back-link a:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateX(-3px);
        }

        .back-link a i {
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        .back-link a:hover i {
            transform: translateX(-2px);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* ===== FORM VALIDATION STYLES ===== */
        .form-control:invalid:not(:placeholder-shown) {
            border-color: var(--danger);
        }

        .form-control:valid:not(:placeholder-shown) {
            border-color: var(--success);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 576px) {
            .user-form-container {
                max-width: 280px; /* Even smaller for mobile */
            }
            
            .form-body {
                padding: 12px;
            }
            
            .form-header {
                padding: 10px;
            }
            
            .form-header h2 {
                font-size: 16px;
            }
        }

        /* ===== LOADING STATE ===== */
        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-submit.loading i {
            animation: pulse 1s infinite;
        }

        /* ===== TOOLTIP STYLES ===== */
        .form-group:hover .input-icon {
            color: var(--primary);
        }
        
        /* Remove any extra spacing */
        .form-group:last-child {
            margin-bottom: 0;
        }
        
        /* Custom scrollbar hide */
        ::-webkit-scrollbar {
            display: none;
        }
        
        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body>
    
    <div class="user-form-container">
        <div class="form-card">
            <!-- Header with Icon - Mini -->
            <div class="form-header">
                <h2><?php echo $id ? 'Edit User' : 'New User'; ?></h2>
                <p><?php echo $id ? 'Update info' : 'Add new user'; ?></p>
                <i class="ti-user"></i>
            </div>
            
            <!-- Form Body - Compact -->
            <div class="form-body">
                <form method="POST" action="create_user_process.php" id="userForm">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    
                    <!-- Name Field -->
                    <div class="form-group">
                        <label>
                            <i class="ti-user"></i>
                            Full Name
                        </label>
                        <div class="input-wrapper">
                            <i class="ti-user input-icon"></i>
                            <input type="text" 
                                name="name" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($name); ?>" 
                                placeholder="Full name"
                                required 
                                autocomplete="off">
                        </div>
                    </div>
                    
                    <!-- Email Field -->
                    <div class="form-group">
                        <label>
                            <i class="ti-email"></i>
                            Email
                        </label>
                        <div class="input-wrapper">
                            <i class="ti-email input-icon"></i>
                            <input type="email" 
                                name="email" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($email); ?>" 
                                placeholder="Email address"
                                required 
                                autocomplete="off">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label>
                            <i class="ti-lock"></i>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <i class="ti-lock input-icon"></i>
                            <input type="password" 
                                name="password" 
                                class="form-control" 
                                placeholder="<?php echo $id ? 'New (optional)' : 'Password'; ?>"
                                <?php echo $id ? '' : 'required'; ?>
                                autocomplete="new-password">
                        </div>
                        <?php if($id): ?>
                            <div class="password-hint">
                                <i class="ti-info-alt"></i>
                                Leave blank to keep current
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Role Field -->
                    <div class="form-group">
                        <label>
                            <i class="ti-id-badge"></i>
                            Role
                        </label>
                        <div class="input-wrapper">
                            <i class="ti-id-badge input-icon"></i>
                            <select name="role" class="form-control" required>
                                <option value="" disabled <?php echo !$role ? 'selected' : ''; ?>>Select role</option>
                                <option value="admin" <?php if($role=='admin') echo 'selected'; ?>>Admin</option>
                                <option value="receptionist" <?php if($role=='receptionist') echo 'selected'; ?>>Receptionist</option>
                                <option value="stylist" <?php if($role=='stylist') echo 'selected'; ?>>Stylist</option>
                                <option value="client" <?php if($role=='client') echo 'selected'; ?>>Client</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions">
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <i class="ti-save"></i>
                            <span><?php echo $id ? 'Update' : 'Create'; ?></span>
                        </button>
                    </div>
                </form>
                
                <!-- Back Link -->
                <div class="back-link">
                    <a href="manage_users.php">
                        <i class="ti-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for loading state -->
    <script>
        document.getElementById('userForm')?.addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
            btn.innerHTML = '<i class="ti-reload"></i><span><?php echo $id ? 'Updating...' : 'Creating...'; ?></span>';
        });
        
        // Force no scroll on body
        document.body.style.overflow = 'hidden';
        window.addEventListener('load', function() {
            document.body.style.overflow = 'hidden';
        });
    </script>

</body>
</html>
<?php include 'footer.php'; ?>