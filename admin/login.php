<?php
session_start();
require_once '../config/database.php';

// Redirect jika sudah login
if(isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit();
}

// Proses login
$error = '';
$success_logout = '';

// Cek apakah ada pesan logout (dari session atau GET)
if(isset($_SESSION['logout_success'])) {
    $success_logout = $_SESSION['logout_success'];
    unset($_SESSION['logout_success']); // Hapus setelah diambil
} elseif(isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $success_logout = "✅ Anda telah berhasil logout.";
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validasi input tidak kosong
    if(empty($username) || empty($password)) {
        $error = "❌ Username dan password harus diisi!";
    } else {
        // Query untuk mencari admin (hanya role admin)
        $query = "SELECT * FROM users WHERE username = ? AND role = 'admin'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            
            // CEK PASSWORD DENGAN PASSWORD_VERIFY()
            if(password_verify($password, $admin['password'])) {
                // Regenerasi session ID untuk keamanan
                session_regenerate_id(true);
                
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['login_time'] = time();
                
                // Log keberhasilan login
                error_log("✅ Login sukses: $username - " . date('Y-m-d H:i:s'));
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = "❌ Username atau password salah!";
                error_log("❌ Login gagal: $username - password salah - " . date('Y-m-d H:i:s'));
            }
        } else {
            $error = "❌ Username atau password salah!";
            error_log("❌ Login gagal: $username - user tidak ditemukan - " . date('Y-m-d H:i:s'));
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin • LOFO</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ===== PREMIUM DARK THEME WITH GRADIENTS ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Premium Dark Color Palette */
            --bg-primary: #0A0F1E;
            --bg-secondary: #151B2B;
            --bg-card: rgba(21, 27, 43, 0.98);
            
            /* Accent Colors */
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --secondary: #EC4899;
            --secondary-dark: #DB2777;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
            --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
            --gradient-success: linear-gradient(135deg, #10B981, #14B8A6);
            --gradient-warning: linear-gradient(135deg, #F59E0B, #FBBF24);
            --gradient-danger: linear-gradient(135deg, #EF4444, #F87171);
            
            /* Text Colors */
            --text-primary: #FFFFFF;
            --text-secondary: #94A3B8;
            --text-muted: #64748B;
            
            /* Shadows */
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.2);
            --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.3);
            --shadow-xl: 0 30px 40px rgba(0, 0, 0, 0.4);
            --shadow-2xl: 0 40px 50px rgba(0, 0, 0, 0.5);
            --shadow-glow: 0 0 50px rgba(99, 102, 241, 0.4);
            
            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-2xl: 24px;
            --radius-3xl: 32px;
            --radius-4xl: 40px;
            --radius-full: 9999px;
            
            /* Spacing */
            --space-xs: 4px;
            --space-sm: 8px;
            --space-md: 12px;
            --space-lg: 16px;
            --space-xl: 20px;
            --space-2xl: 24px;
            --space-3xl: 32px;
            --space-4xl: 40px;
            --space-5xl: 48px;
            --space-6xl: 56px;
            --space-7xl: 64px;
            --space-8xl: 72px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* ===== ANIMATED BACKGROUND ===== */
        .premium-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.2;
            mix-blend-mode: screen;
            animation: orbFloat 30s ease-in-out infinite;
        }

        .orb-1 {
            width: 800px;
            height: 800px;
            background: var(--primary);
            top: -300px;
            right: -300px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 700px;
            height: 700px;
            background: var(--secondary);
            bottom: -300px;
            left: -300px;
            animation-delay: 10s;
        }

        .orb-3 {
            width: 600px;
            height: 600px;
            background: var(--success);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 20s;
            opacity: 0.15;
        }

        .noise-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjc0IiBudW1PY3RhdmVzPSIzIiAvPjwvZmlsdGVyPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbHRlcj0idXJsKCNmKSIgb3BhY2l0eT0iMC4wMjUiIC8+PC9zdmc+');
            opacity: 0.1;
            pointer-events: none;
            z-index: -1;
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 80px 80px;
            pointer-events: none;
            z-index: -1;
        }

        .vignette-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(10, 15, 30, 0.9) 100%);
            pointer-events: none;
            z-index: -1;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(80px, -80px) scale(1.2); }
            50% { transform: translate(-50px, 60px) scale(0.9); }
            75% { transform: translate(-80px, -50px) scale(1.1); }
        }

        /* ===== CONTAINER ===== */
        .container-login {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: var(--space-6xl) var(--space-4xl);
            position: relative;
            z-index: 10;
        }

        /* ===== LOGIN CARD ===== */
        .login-card-premium {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-4xl);
            overflow: hidden;
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            animation: slideUp 0.8s ease;
            position: relative;
        }

        .login-card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: var(--gradient-primary);
            z-index: 2;
        }

        .login-card-premium::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ===== HEADER ===== */
        .login-header {
            padding: var(--space-6xl) var(--space-6xl) var(--space-3xl);
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .logo-wrapper {
            width: 120px;
            height: 120px;
            background: var(--gradient-primary);
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-3xl);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            position: relative;
            animation: pulse 3s ease infinite;
        }

        .logo-wrapper i {
            font-size: 4.5rem;
            color: white;
        }

        .login-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
            letter-spacing: -0.02em;
        }

        .login-header p {
            color: var(--text-secondary);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
        }

        .login-header p i {
            color: var(--primary);
        }

        /* ===== BODY ===== */
        .login-body {
            padding: var(--space-3xl) var(--space-6xl) var(--space-4xl);
            position: relative;
            z-index: 2;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: var(--space-3xl);
        }

        .form-label {
            display: block;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: var(--space-md);
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: var(--space-xl);
            color: var(--text-muted);
            font-size: 1.3rem;
            transition: all 0.3s;
            z-index: 1;
        }

        .form-input {
            width: 100%;
            padding: var(--space-xl) var(--space-xl) var(--space-xl) 60px;
            background: rgba(10, 15, 30, 0.7);
            border: 2px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            color: var(--text-primary);
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border-bottom: 4px solid rgba(99, 102, 241, 0.2);
        }

        .form-input:focus {
            border-color: var(--primary);
            border-bottom-color: var(--primary);
            box-shadow: 0 12px 24px rgba(99, 102, 241, 0.3);
            outline: none;
            background: rgba(10, 15, 30, 0.9);
        }

        .form-input:focus + .input-icon {
            color: var(--primary);
        }

        .form-input::placeholder {
            color: var(--text-muted);
            font-size: 1rem;
        }

        .toggle-password {
            position: absolute;
            right: var(--space-xl);
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        /* ===== FORM OPTIONS ===== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--space-3xl);
            flex-wrap: wrap;
            gap: var(--space-md);
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            cursor: pointer;
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--primary);
            background: transparent;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .forgot-link:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        /* ===== BUTTON ===== */
        .btn-login {
            width: 100%;
            padding: var(--space-xl) var(--space-2xl);
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--radius-2xl);
            font-size: 1.2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            border-bottom: 4px solid var(--primary-dark);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login i {
            font-size: 1.3rem;
            transition: transform 0.3s;
        }

        .btn-login:hover i {
            transform: translateX(8px);
        }

        /* ===== FOOTER ===== */
        .login-footer {
            padding: var(--space-3xl) var(--space-6xl) var(--space-4xl);
            text-align: center;
            border-top: 2px solid rgba(99, 102, 241, 0.2);
            position: relative;
            z-index: 2;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: var(--primary);
            transform: translateX(-5px);
        }

        .copyright {
            margin-top: var(--space-xl);
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .copyright i {
            color: var(--secondary);
        }

        /* ===== ALERT ===== */
        .alert-premium {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-left: 8px solid var(--danger);
            border-radius: var(--radius-2xl);
            padding: var(--space-xl) var(--space-2xl);
            margin-bottom: var(--space-3xl);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            color: #FCA5A5;
            animation: shake 0.5s ease;
            transition: all 0.3s ease;
        }

        .alert-premium.success {
            background: rgba(16, 185, 129, 0.15);
            border-left-color: var(--success);
            color: #A7F3D0;
        }

        .alert-premium.success i {
            color: var(--success);
        }

        .alert-premium i {
            font-size: 2rem;
            color: var(--danger);
        }

        /* Alert close button */
        .alert-close {
            margin-left: auto;
            background: transparent;
            border: none;
            color: inherit;
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s;
            padding: 0;
            line-height: 1;
        }

        .alert-close:hover {
            opacity: 1;
        }

        /* Auto hide animation */
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
                display: none;
            }
        }

        .alert-hide {
            animation: slideOut 0.5s ease forwards;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        /* ===== INFO DEFAULTS ===== */
        .info-defaults {
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-2xl);
            padding: var(--space-xl) var(--space-2xl);
            margin-top: var(--space-3xl);
            display: flex;
            align-items: center;
            gap: var(--space-xl);
        }

        .info-defaults i {
            font-size: 2.2rem;
            color: var(--primary);
        }

        .info-defaults div {
            flex: 1;
        }

        .info-defaults strong {
            color: var(--primary);
            font-size: 1rem;
            display: block;
            margin-bottom: var(--space-xs);
        }

        .info-defaults p {
            margin: 0;
            font-size: 0.95rem;
            color: var(--text-secondary);
        }

        .info-defaults code {
            background: rgba(99, 102, 241, 0.2);
            padding: 4px 8px;
            border-radius: var(--radius-md);
            color: var(--primary-light);
            font-size: 0.9rem;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: var(--shadow-2xl), var(--shadow-glow);
            }
            50% {
                box-shadow: var(--shadow-2xl), 0 0 60px rgba(99, 102, 241, 0.6);
                transform: scale(1.05);
            }
        }

        /* ===== LOADING SPINNER ===== */
        .spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ===== RIPPLE EFFECT ===== */
        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
            width: 100px;
            height: 100px;
            margin-left: -50px;
            margin-top: -50px;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (min-width: 1400px) {
            .container-login {
                max-width: 700px;
            }
        }

        @media (max-width: 768px) {
            .container-login {
                max-width: 550px;
                padding: var(--space-4xl) var(--space-3xl);
            }

            .login-header {
                padding: var(--space-4xl) var(--space-4xl) var(--space-2xl);
            }

            .login-body {
                padding: var(--space-2xl) var(--space-4xl) var(--space-3xl);
            }

            .login-footer {
                padding: var(--space-2xl) var(--space-4xl) var(--space-3xl);
            }

            .logo-wrapper {
                width: 100px;
                height: 100px;
            }

            .logo-wrapper i {
                font-size: 3.5rem;
            }

            .login-header h1 {
                font-size: 2.2rem;
            }

            .login-header p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .container-login {
                max-width: 100%;
                padding: var(--space-2xl) var(--space-lg);
            }

            .login-card-premium {
                border-radius: var(--radius-3xl);
            }

            .login-header {
                padding: var(--space-3xl) var(--space-3xl) var(--space-2xl);
            }

            .login-body {
                padding: var(--space-xl) var(--space-3xl) var(--space-2xl);
            }

            .login-footer {
                padding: var(--space-xl) var(--space-3xl) var(--space-2xl);
            }

            .logo-wrapper {
                width: 80px;
                height: 80px;
                margin-bottom: var(--space-2xl);
            }

            .logo-wrapper i {
                font-size: 2.8rem;
            }

            .login-header h1 {
                font-size: 1.8rem;
            }

            .login-header p {
                font-size: 0.95rem;
            }

            .form-group {
                margin-bottom: var(--space-2xl);
            }

            .form-label {
                font-size: 0.95rem;
            }

            .form-input {
                padding: var(--space-lg) var(--space-lg) var(--space-lg) 50px;
                font-size: 1rem;
            }

            .input-icon {
                font-size: 1.1rem;
                left: var(--space-lg);
            }

            .toggle-password {
                font-size: 1.1rem;
                right: var(--space-lg);
            }

            .form-options {
                margin-bottom: var(--space-2xl);
            }

            .checkbox-wrapper {
                font-size: 0.95rem;
            }

            .checkbox-wrapper input[type="checkbox"] {
                width: 18px;
                height: 18px;
            }

            .forgot-link {
                font-size: 0.95rem;
            }

            .btn-login {
                padding: var(--space-lg) var(--space-xl);
                font-size: 1rem;
            }

            .info-defaults {
                padding: var(--space-lg);
                gap: var(--space-lg);
            }

            .info-defaults i {
                font-size: 1.8rem;
            }

            .info-defaults strong {
                font-size: 0.95rem;
            }

            .info-defaults p {
                font-size: 0.85rem;
            }

            .info-defaults code {
                font-size: 0.8rem;
                padding: 2px 6px;
            }

            .back-link {
                font-size: 0.95rem;
            }

            .copyright {
                font-size: 0.8rem;
            }
        }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 12px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: var(--radius-full);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gradient-secondary);
        }
    </style>
</head>
<body>
    <!-- PREMIUM ANIMATED BACKGROUND -->
    <div class="premium-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="noise-overlay"></div>
        <div class="grid-overlay"></div>
        <div class="vignette-overlay"></div>
    </div>

    <div class="container-login">
        <div class="login-card-premium">
            <!-- HEADER -->
            <div class="login-header">
                <div class="logo-wrapper">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1>Admin Dashboard</h1>
                <p>
                    <i class="bi bi-box-seam"></i>
                    Lost & Found System
                </p>
            </div>
            
            <!-- BODY -->
            <div class="login-body">
                <?php if(!empty($success_logout)): ?>
                <div class="alert-premium success" id="alertSuccess">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?php echo htmlspecialchars($success_logout); ?></span>
                    <button type="button" class="alert-close" onclick="closeAlert(this)">&times;</button>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($error)): ?>
                <div class="alert-premium" id="alertError">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                    <button type="button" class="alert-close" onclick="closeAlert(this)">&times;</button>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="loginForm">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" class="form-input" id="username" name="username" 
                                   placeholder="Masukkan username" required autocomplete="off"
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-input" id="password" name="password" 
                                   placeholder="Masukkan password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" id="remember" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="#" class="forgot-link">Lupa password?</a>
                    </div>
                    
                    <button type="submit" class="btn-login" id="loginBtn">
                        <span>Masuk ke Dashboard</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
                
                <!-- INFO DEFAULTS - TAMPILAN DEMO -->
                <div class="info-defaults">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <strong>Demo Login Admin</strong>
                        <p>
                            <i class="bi bi-person-check"></i> Username: <code>admin</code><br>
                            <i class="bi bi-key"></i> Password: <code>admin123</code>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- FOOTER -->
            <div class="login-footer">
                <a href="../index.php" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Beranda
                </a>
                <div class="copyright">
                    <i class="bi bi-c-circle"></i> 2026 LOFO SMKN 2 Bangkalan
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        }

        // Close alert with animation
        function closeAlert(button) {
            const alert = button.closest('.alert-premium');
            alert.classList.add('alert-hide');
            setTimeout(() => {
                alert.remove();
            }, 500);
        }

        // Auto hide alert after 5 seconds
        function autoHideAlert() {
            const alerts = document.querySelectorAll('.alert-premium');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert && document.body.contains(alert)) {
                        alert.classList.add('alert-hide');
                        setTimeout(() => {
                            if (alert && document.body.contains(alert)) {
                                alert.remove();
                            }
                        }, 500);
                    }
                }, 5000);
            });
        }

        // Call auto hide on page load
        document.addEventListener('DOMContentLoaded', function() {
            autoHideAlert();
        });

        // Form validation dengan animasi
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (username === '' || password === '') {
                e.preventDefault();
                showCustomAlert('⚠️ Username dan password harus diisi!', 'error');
                return false;
            }
            
            // Animasi loading pada tombol
            const btn = document.getElementById('loginBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Memproses...';
            btn.style.pointerEvents = 'none';
            
            // Form akan submit secara normal
            return true;
        });

        // Function to show custom alert without page reload
        function showCustomAlert(message, type) {
            // Remove existing alerts first
            const existingAlerts = document.querySelectorAll('.alert-premium');
            existingAlerts.forEach(alert => alert.remove());
            
            // Create new alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert-premium' + (type === 'success' ? ' success' : '');
            
            const icon = document.createElement('i');
            icon.className = type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-triangle-fill';
            
            const span = document.createElement('span');
            span.textContent = message;
            
            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'alert-close';
            closeBtn.innerHTML = '&times;';
            closeBtn.onclick = function() { closeAlert(this); };
            
            alertDiv.appendChild(icon);
            alertDiv.appendChild(span);
            alertDiv.appendChild(closeBtn);
            
            // Insert at the top of login body
            const loginBody = document.querySelector('.login-body');
            const firstElement = loginBody.firstChild;
            loginBody.insertBefore(alertDiv, firstElement);
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                if (alertDiv && document.body.contains(alertDiv)) {
                    alertDiv.classList.add('alert-hide');
                    setTimeout(() => {
                        if (alertDiv && document.body.contains(alertDiv)) {
                            alertDiv.remove();
                        }
                    }, 500);
                }
            }, 5000);
        }

        // Auto focus ke field pertama
        document.getElementById('username').focus();

        // Efek ripple pada tombol
        document.querySelectorAll('.btn-login').forEach(button => {
            button.addEventListener('click', function(e) {
                if (e.target.closest('.btn-login')) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple-effect');
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    
                    this.style.position = 'relative';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                }
            });
        });

        // Remember me functionality
        document.getElementById('remember').addEventListener('change', function() {
            if (this.checked) {
                localStorage.setItem('rememberMe', 'true');
                const username = document.getElementById('username').value;
                if(username) localStorage.setItem('savedUsername', username);
            } else {
                localStorage.removeItem('rememberMe');
                localStorage.removeItem('savedUsername');
            }
        });

        // Load saved username if remember me was checked
        if (localStorage.getItem('rememberMe') === 'true') {
            document.getElementById('remember').checked = true;
            const savedUsername = localStorage.getItem('savedUsername');
            if(savedUsername) {
                document.getElementById('username').value = savedUsername;
            }
        }

        // Save username when form is submitted
        document.getElementById('loginForm').addEventListener('submit', function() {
            if(document.getElementById('remember').checked) {
                const username = document.getElementById('username').value;
                localStorage.setItem('savedUsername', username);
            }
        });

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>