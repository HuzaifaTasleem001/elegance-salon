<?php
// login_process.php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: frontend/index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo "<script>
        alert('Email and Password required!');
        window.location.href = 'frontend/index.php';
    </script>";
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id, $name, $user_email, $hash, $role);

if ($stmt->fetch()) {
    if (password_verify($password, $hash)) {
        // ✅ LOGIN SUCCESS
        $_SESSION['user_id'] = $id;
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $user_email;
        $_SESSION['role'] = $role;

        if ($role === 'admin') {
            header("Location: backend/admin_dashboard.php");
        } elseif ($role === 'receptionist') {
            header("Location: backend/receptionist_dashboard.php");
        } elseif ($role === 'stylist') {
            header("Location: backend/stylist_dashboard.php");
        } else {
            header("Location: frontend/welcome.php");
        }
        exit;

    } else {
        // ❌ WRONG PASSWORD
        echo "<script>
            alert('Invalid password. Please try again!');
            window.location.href = 'frontend/index.php';
        </script>";
        exit;
    }

} else {
    // ❌ USER NOT FOUND
    echo "<script>
        alert('This email is not registered. Please signup first!');
        window.location.href = 'frontend/index.php';
    </script>";
    exit;
}

$stmt->close();
?>